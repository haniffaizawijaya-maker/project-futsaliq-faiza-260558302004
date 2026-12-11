<?php

namespace App\Livewire;

use App\Models\MatchRecord;
use App\Models\SkillAssessment;
use App\Models\TacticalPlay;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Defensive Tactical Playbook – FUTSALIQ')]
class DefensivePlaybookPage extends Component
{
    public string $categoryTab = 'All';

    public string $search = '';

    public string $selectedSlug = 'man-to-man-defense';

    // Training Planner form
    public string $scheduleTitle = '';

    public string $scheduledAt = '';

    public string $location = 'GOR Futsal Arena Utama';

    public string $notes = '';

    public function mount(): void
    {
        $this->scheduledAt = now()->addDays(2)->format('Y-m-d\TH:i');
        $this->syncScheduleForm();
    }

    public function selectPlay(string $slug): void
    {
        $this->selectedSlug = $slug;
        $this->syncScheduleForm();
    }

    private function syncScheduleForm(): void
    {
        $play = TacticalPlay::where('slug', $this->selectedSlug)->first();
        if ($play) {
            $this->scheduleTitle = "Latihan Defense: {$play->title}";
            $this->notes = "Fokus: {$play->objective} ({$play->difficulty})";
        }
    }

    public function scheduleDefenseTraining(): void
    {
        $user = Auth::user();
        if (! $user->isCoach() && ! $user->isAdmin()) {
            abort(403);
        }

        $play = TacticalPlay::where('slug', $this->selectedSlug)->firstOrFail();

        $validated = $this->validate([
            'scheduleTitle' => ['required', 'string', 'max:255'],
            'scheduledAt' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        TrainingSchedule::create([
            'tactical_play_id' => $play->id,
            'coach_id' => $user->id,
            'title' => $validated['scheduleTitle'],
            'scheduled_at' => $validated['scheduledAt'],
            'location' => $validated['location'],
            'target_position' => $play->target_position,
            'status' => 'upcoming',
            'notes' => $validated['notes'],
        ]);

        session()->flash('status', "Sesi latihan pertahanan '{$play->title}' berhasil ditambahkan ke Jadwal Latihan!");
    }

    /**
     * @return array{has_data: bool, conceded_avg: float, stamina_avg: int, recommendation: string, drill: string}
     */
    private function buildDefensiveAiAdvice(?TacticalPlay $play): array
    {
        $matchCount = MatchRecord::count();
        $assessCount = SkillAssessment::count();

        if ($matchCount === 0 && $assessCount === 0) {
            return [
                'has_data' => false,
                'conceded_avg' => 0,
                'stamina_avg' => 0,
                'recommendation' => 'Data pertandingan dan penilaian pemain di database belum cukup. Tambahkan Match Record dan Skill Assessment terlebih dahulu agar AI dapat menyarankan sistem pertahanan yang akurat.',
                'drill' => 'Belum ada rekomendasi spesifik karena data belum tersedia.',
            ];
        }

        $concededAvg = $matchCount > 0 ? round((float) MatchRecord::avg('goals_against'), 1) : 0.0;
        $staminaAvg = $assessCount > 0 ? (int) round((float) SkillAssessment::avg('stamina')) : 0;

        $rec = "Analisis Data Aktual ({$matchCount} laga, {$assessCount} assessment): "
            ."Rata-rata kebobolan tim adalah {$concededAvg} gol/laga dengan rata-rata Stamina skuad {$staminaAvg}/100. ";

        if ($concededAvg >= 2.5) {
            $rec .= 'Tim perlu memprioritaskan Low Block atau Zonal Defense + Second Post Coverage untuk meredam gol di depan kotak penalti. ';
        } else {
            $rec .= 'Pertahanan tim cukup solid; Anda dapat menerapkan Mid Block atau Pressing Trap secara situasional. ';
        }

        if ($staminaAvg > 0 && $staminaAvg < 72 && $play && str_contains($play->slug, 'high-press')) {
            $rec .= 'Peringatan: Rata-rata stamina di bawah 72/100 membuat High Press berisiko bocor di babak kedua.';
        }

        return [
            'has_data' => true,
            'conceded_avg' => $concededAvg,
            'stamina_avg' => $staminaAvg,
            'recommendation' => $rec,
            'drill' => $play ? ($play->recommended_drills[0] ?? 'Drill Pertahanan 5v5 (20 Menit)') : 'Drill Pertahanan 5v5',
        ];
    }

    public function render()
    {
        $categories = ['Defensive Systems', 'Defensive Formations', 'Defensive Movement Library'];

        $plays = TacticalPlay::query()
            ->whereIn('category', $categories)
            ->when($this->categoryTab !== 'All', fn ($q) => $q->where('category', $this->categoryTab))
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->orderBy('id')
            ->get();

        $activePlay = TacticalPlay::where('slug', $this->selectedSlug)->first() ?? $plays->first();

        return view('livewire.defensive-playbook-page', [
            'plays' => $plays,
            'activePlay' => $activePlay,
            'aiAdvice' => $this->buildDefensiveAiAdvice($activePlay),
            'canManageTraining' => Auth::user()->isCoach() || Auth::user()->isAdmin(),
        ])->layoutData(['header' => 'Defensive Tactical Playbook (5v5)']);
    }
}
