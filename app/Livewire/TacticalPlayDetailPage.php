<?php

namespace App\Livewire;

use App\Models\SkillAssessment;
use App\Models\TacticalBoard;
use App\Models\TacticalPlay;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Taktik 5v5 – FUTSALIQ')]
class TacticalPlayDetailPage extends Component
{
    public TacticalPlay $play;

    public string $compareSlug = '';

    // Training Planner Integration
    public string $scheduleTitle = '';

    public string $scheduledAt = '';

    public string $location = 'GOR Futsal Arena Utama';

    public string $notes = '';

    public function mount(string $slug): void
    {
        $this->play = TacticalPlay::where('slug', $slug)->firstOrFail();
        $this->scheduleTitle = "Latihan Taktik: {$this->play->title}";
        $this->scheduledAt = now()->addDays(2)->format('Y-m-d\TH:i');
        $this->notes = "Fokus: {$this->play->objective} ({$this->play->difficulty})";
    }

    public function saveSetupToBoard(array $teamPositions, array $oppPositions, array $ballPos, array $arrows): void
    {
        $players = User::where('role', 'player')->orderBy('id')->get();
        $mappedPositions = [];
        foreach ($players as $index => $player) {
            $coord = $teamPositions[$index] ?? null;
            if (is_array($coord)) {
                $mappedPositions[$player->id] = [
                    'x' => round((float) ($coord['x'] ?? $coord[0] ?? 50), 1),
                    'y' => round((float) ($coord['y'] ?? $coord[1] ?? 50), 1),
                ];
            }
        }

        $mappedOpponents = [];
        foreach (['L1', 'L2', 'L3', 'L4', 'L5'] as $idx => $key) {
            $coord = $oppPositions[$idx] ?? null;
            if (is_array($coord)) {
                $mappedOpponents[$key] = [
                    'x' => round((float) ($coord['x'] ?? $coord[0] ?? 75), 1),
                    'y' => round((float) ($coord['y'] ?? $coord[1] ?? 50), 1),
                ];
            }
        }

        $mappedArrows = array_values(array_map(static fn (array $a): array => [
            'type' => $a['type'] ?? 'pass',
            'x1' => round((float) ($a['x1'] ?? 50), 1),
            'y1' => round((float) ($a['y1'] ?? 50), 1),
            'x2' => round((float) ($a['x2'] ?? 60), 1),
            'y2' => round((float) ($a['y2'] ?? 50), 1),
        ], $arrows));

        TacticalBoard::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'formation' => $this->play->slug,
                'positions' => $mappedPositions,
                'opponent_positions' => $mappedOpponents,
                'ball_position' => [
                    'x' => round((float) ($ballPos['x'] ?? 50), 1),
                    'y' => round((float) ($ballPos['y'] ?? 50), 1),
                ],
                'tactical_lines' => $mappedArrows,
            ]
        );

        session()->flash('status', "Setup taktik '{$this->play->title}' berhasil disimpan ke Tactical Board Anda!");
    }

    public function scheduleTraining(): void
    {
        $user = Auth::user();
        if (! $user->isCoach() && ! $user->isAdmin()) {
            abort(403);
        }

        $validated = $this->validate([
            'scheduleTitle' => ['required', 'string', 'max:255'],
            'scheduledAt' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        TrainingSchedule::create([
            'tactical_play_id' => $this->play->id,
            'coach_id' => $user->id,
            'title' => $validated['scheduleTitle'],
            'scheduled_at' => $validated['scheduledAt'],
            'location' => $validated['location'],
            'target_position' => $this->play->target_position,
            'status' => 'upcoming',
            'notes' => $validated['notes'],
        ]);

        session()->flash('status', "Sesi latihan untuk '{$this->play->title}' berhasil ditambahkan ke Jadwal Latihan!");
    }

    /**
     * @return array{has_data: bool, team_avg: array<string, int>, verdict: string, alternative: string}
     */
    private function buildAiAdvice(): array
    {
        $count = SkillAssessment::count();
        if ($count === 0) {
            return [
                'has_data' => false,
                'team_avg' => [],
                'verdict' => 'Data penilaian pemain di database belum cukup untuk memberikan analisis kesiapan tim terhadap taktik ini.',
                'alternative' => 'Silakan isi Skill Assessment terlebih dahulu agar AI dapat mencocokkan taktik dengan kekuatan tim aktual.',
            ];
        }

        $avg = SkillAssessment::selectRaw('AVG(passing) as p, AVG(shooting) as s, AVG(dribbling) as d, AVG(speed) as sp, AVG(stamina) as st, AVG(ball_control) as bc')->first();
        $teamAvg = [
            'Passing' => (int) round($avg->p),
            'Shooting' => (int) round($avg->s),
            'Dribbling' => (int) round($avg->d),
            'Speed' => (int) round($avg->sp),
            'Stamina' => (int) round($avg->st),
            'Ball Control' => (int) round($avg->bc),
        ];

        $weakestKey = array_keys($teamAvg, min($teamAvg))[0];
        $strongestKey = array_keys($teamAvg, max($teamAvg))[0];

        $verdict = "Berdasarkan data aktual ({$count} assessment): Kekuatan tim ada di {$strongestKey} ({$teamAvg[$strongestKey]}/100), "
            ."sedangkan titik terlemah adalah {$weakestKey} ({$teamAvg[$weakestKey]}/100). ";

        if ($this->play->difficulty === 'Pro' && $teamAvg[$weakestKey] < 72) {
            $verdict .= "Taktik '{$this->play->title}' bertipe Pro sehingga menuntut intensitas tinggi; tingkatkan {$weakestKey} terlebih dahulu agar eksekusi tidak mudah bocor.";
            $alternative = 'Alternatif lebih aman: Formasi 3-1, Mid Block, atau Wall Pass.';
        } else {
            $verdict .= "Tim cukup siap menjalankan '{$this->play->title}' dengan memanfaatkan keunggulan {$strongestKey} ({$teamAvg[$strongestKey]}/100).";
            $alternative = 'Alternatif pelengkap: Paralela atau Second Post Attack untuk variasi finishing.';
        }

        return [
            'has_data' => true,
            'team_avg' => $teamAvg,
            'verdict' => $verdict,
            'alternative' => $alternative,
        ];
    }

    public function render()
    {
        $allPlays = TacticalPlay::select('id', 'slug', 'title', 'category', 'difficulty', 'target_position', 'objective')->orderBy('title')->get();
        $comparedPlay = $this->compareSlug ? TacticalPlay::where('slug', $this->compareSlug)->first() : null;

        return view('livewire.tactical-play-detail-page', [
            'aiAdvice' => $this->buildAiAdvice(),
            'allPlays' => $allPlays,
            'comparedPlay' => $comparedPlay,
            'canManageTraining' => Auth::user()->isCoach() || Auth::user()->isAdmin(),
        ])->layoutData(['header' => $this->play->title]);
    }
}
