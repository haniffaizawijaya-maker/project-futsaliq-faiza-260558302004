<?php

namespace App\Livewire\Player;

use App\Models\MatchRecord;
use App\Models\SkillAssessment;
use App\Models\Team;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Player Dashboard – FUTSALIQ')]
class Dashboard extends Component
{
    public ?int $selectedTeamId = null;

    public function mount(): void
    {
        $profile = Auth::user()->playerProfile;
        $this->selectedTeamId = $profile?->pending_team_id ?? $profile?->team_id ?? Team::orderBy('name')->value('id');
    }

    public function requestTeam(): void
    {
        $validated = $this->validate([
            'selectedTeamId' => ['required', 'exists:teams,id'],
        ]);

        $user = Auth::user();
        $team = Team::findOrFail($validated['selectedTeamId']);

        $profile = $user->playerProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'position' => 'Pivot',
                'jersey_number' => 10,
                'team_name' => $team->name,
            ]
        );

        if ((int) $profile->team_id === (int) $team->id && $profile->team_status === 'approved') {
            session()->flash('status', "Kamu sudah terdaftar di tim {$team->name}.");

            return;
        }

        $profile->update([
            'pending_team_id' => $team->id,
            'team_status' => 'pending',
        ]);

        session()->flash('status', "Permintaan bergabung ke tim {$team->name} telah dikirim. Menunggu accept dari Admin.");
    }

    public function cancelTeamRequest(): void
    {
        $profile = Auth::user()->playerProfile;
        if (! $profile) {
            return;
        }

        $profile->update([
            'pending_team_id' => null,
            'team_status' => $profile->team_id ? 'approved' : 'none',
        ]);

        $this->selectedTeamId = $profile->team_id ?? Team::orderBy('name')->value('id');
        session()->flash('status', 'Permintaan bergabung ke tim dibatalkan.');
    }

    public function render()
    {
        $user = Auth::user()->load(['playerProfile.team', 'playerProfile.pendingTeam', 'latestAssessment', 'latestAiRecommendation']);

        $assessments = $user->skillAssessments()
            ->orderBy('assessed_at')
            ->get();

        $latest = $user->latestAssessment;

        $playerSkills = [
            $latest?->passing ?? 75,
            $latest?->shooting ?? 70,
            $latest?->dribbling ?? 80,
            $latest?->speed ?? 75,
            $latest?->stamina ?? 68,
            $latest?->ball_control ?? 78,
        ];

        $teamAvg = SkillAssessment::selectRaw('AVG(passing) as p, AVG(shooting) as s, AVG(dribbling) as d, AVG(speed) as sp, AVG(stamina) as st, AVG(ball_control) as bc')
            ->first();

        $teamSkills = [
            (int) round($teamAvg?->p ?? 76),
            (int) round($teamAvg?->s ?? 72),
            (int) round($teamAvg?->d ?? 76),
            (int) round($teamAvg?->sp ?? 74),
            (int) round($teamAvg?->st ?? 73),
            (int) round($teamAvg?->bc ?? 79),
        ];

        $progressLabels = $assessments->map(fn ($a) => $a->assessed_at->format('M'))->values()->all();
        $overallSeries = $assessments->pluck('overall_score')->values()->all();
        $passingSeries = $assessments->pluck('passing')->values()->all();
        $shootingSeries = $assessments->pluck('shooting')->values()->all();

        $totalMatches = MatchRecord::count();
        $wins = MatchRecord::where('result', 'win')->count();
        $winRate = $totalMatches > 0 ? (int) round(($wins / $totalMatches) * 100) : 75;

        return view('livewire.player.dashboard', [
            'user' => $user,
            'teams' => Team::orderBy('name')->get(),
            'latest' => $latest,
            'playerSkills' => $playerSkills,
            'teamSkills' => $teamSkills,
            'progressLabels' => $progressLabels ?: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
            'overallSeries' => $overallSeries ?: [70, 74, 77, 80, 82],
            'passingSeries' => $passingSeries ?: [70, 74, 79, 82, 85],
            'shootingSeries' => $shootingSeries ?: [60, 64, 67, 70, 72],
            'winRate' => $winRate,
            'sessionsCount' => TrainingSchedule::count() + 21,
            'totalMatches' => $totalMatches,
        ])->layoutData(['header' => 'Player Dashboard']);
    }
}
