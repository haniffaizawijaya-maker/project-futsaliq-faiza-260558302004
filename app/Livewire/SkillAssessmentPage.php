<?php

namespace App\Livewire;

use App\Models\SkillAssessment;
use App\Models\User;
use App\Services\AiFutsalTrainerService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Skill Assessment – FUTSALIQ')]
class SkillAssessmentPage extends Component
{
    public int $player_id = 0;

    public int $passing = 80;

    public int $shooting = 72;

    public int $dribbling = 85;

    public int $speed = 76;

    public int $stamina = 68;

    public int $ball_control = 82;

    public string $notes = '';

    public function mount(): void
    {
        $user = Auth::user();
        $requestedPlayer = (int) request()->query('player', 0);

        if ($user->isCoach() || $user->isAdmin()) {
            $firstPlayer = User::where('role', 'player')->first();
            $this->player_id = $requestedPlayer ?: ($firstPlayer?->id ?? $user->id);
        } else {
            $this->player_id = $user->id;
        }

        $latest = SkillAssessment::where('player_id', $this->player_id)->latest('assessed_at')->first();
        if ($latest) {
            $this->passing = $latest->passing;
            $this->shooting = $latest->shooting;
            $this->dribbling = $latest->dribbling;
            $this->speed = $latest->speed;
            $this->stamina = $latest->stamina;
            $this->ball_control = $latest->ball_control;
        }
    }

    public function getOverallProperty(): int
    {
        return (int) round((
            $this->passing +
            $this->shooting +
            $this->dribbling +
            $this->speed +
            $this->stamina +
            $this->ball_control
        ) / 6);
    }

    public function saveAssessment(AiFutsalTrainerService $aiService): void
    {
        $this->validate([
            'player_id' => ['required', 'exists:users,id'],
            'passing' => ['required', 'integer', 'min:1', 'max:100'],
            'shooting' => ['required', 'integer', 'min:1', 'max:100'],
            'dribbling' => ['required', 'integer', 'min:1', 'max:100'],
            'speed' => ['required', 'integer', 'min:1', 'max:100'],
            'stamina' => ['required', 'integer', 'min:1', 'max:100'],
            'ball_control' => ['required', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $targetId = ($user->isCoach() || $user->isAdmin()) ? $this->player_id : $user->id;
        $player = User::with('playerProfile')->findOrFail($targetId);

        $assessment = SkillAssessment::create([
            'player_id' => $player->id,
            'assessed_by' => $user->id,
            'assessed_at' => now()->toDateString(),
            'passing' => $this->passing,
            'shooting' => $this->shooting,
            'dribbling' => $this->dribbling,
            'speed' => $this->speed,
            'stamina' => $this->stamina,
            'ball_control' => $this->ball_control,
            'overall_score' => $this->overall,
            'notes' => $this->notes ?: 'Penilaian kemampuan futsal.',
        ]);

        $aiService->generateFromAssessment($player, $assessment);

        session()->flash('status', "Assessment untuk {$player->name} (Overall: {$assessment->overall_score}/100) berhasil disimpan & dianalisis AI!");
    }

    public function render()
    {
        $user = Auth::user();
        $players = ($user->isCoach() || $user->isAdmin())
            ? User::where('role', 'player')->orderBy('name')->get()
            : collect([$user]);

        $history = SkillAssessment::where('player_id', $this->player_id)
            ->orderByDesc('assessed_at')
            ->take(5)
            ->get();

        return view('livewire.skill-assessment-page', [
            'players' => $players,
            'history' => $history,
            'canSelectPlayer' => $user->isCoach() || $user->isAdmin(),
        ])->layoutData(['header' => 'Skill Assessment']);
    }
}
