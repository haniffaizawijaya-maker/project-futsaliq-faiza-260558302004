<?php

namespace App\Livewire\Coach;

use App\Models\MatchRecord;
use App\Models\SkillAssessment;
use App\Models\TacticalPlay;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Coach Dashboard – FUTSALIQ')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $team = $user->isAdmin() ? null : $user->managedTeam;

        $players = User::where('role', 'player')
            ->with(['playerProfile', 'latestAssessment'])
            ->when($team, fn ($q) => $q->whereHas('playerProfile', fn ($p) => $p->where('team_id', $team->id)))
            ->orderBy('id')
            ->get();

        $schedules = TrainingSchedule::with('coach')
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $featuredPlay = TacticalPlay::where('slug', 'diamond-1-2-1')->first()
            ?? TacticalPlay::first();

        $totalPlayers = $players->count();
        $avgTeamScore = $totalPlayers > 0
            ? (int) round($players->avg(fn ($p) => $p->latestAssessment?->overall_score ?? 0))
            : 0;
        $upcomingCount = TrainingSchedule::where('status', 'upcoming')->count();
        $wins = MatchRecord::where('result', 'win')->count();
        $allMatchCount = MatchRecord::count();
        $winRate = $allMatchCount > 0 ? (int) round(($wins / $allMatchCount) * 100) : 0;

        $concededAvg = $allMatchCount > 0 ? round((float) MatchRecord::avg('goals_against'), 1) : 0.0;
        $staminaAvg = SkillAssessment::count() > 0 ? (int) round((float) SkillAssessment::avg('stamina')) : 0;

        $aiFocus = $totalPlayers === 0
            ? [
                'title' => 'Lengkapi Skuad & Penilaian Awal',
                'summary' => 'Tambahkan anggota tim Anda dan isi Skill Assessment agar AI dapat menganalisis kebutuhan latihan tim.',
                'drills' => [
                    ['name' => 'Tambah Anggota Tim & Foto Kartu', 'duration' => '5 menit'],
                    ['name' => 'Tes Dasar Passing & Stamina 5v5', 'duration' => '20 menit'],
                    ['name' => 'Simulasi Formasi Dasar 1-2-1', 'duration' => '15 menit'],
                ],
            ]
            : [
                'title' => $concededAvg >= 2.0 ? 'Fokus Latihan: Defensive Transition' : 'Fokus Latihan: Pressing & Finishing',
                'summary' => "Data aktual: rata-rata kebobolan {$concededAvg} gol/laga dengan stamina skuad {$staminaAvg}/100. Tingkatkan koordinasi transisi bertahan.",
                'drills' => [
                    ['name' => 'Latihan transisi 4v3', 'duration' => '20 menit'],
                    ['name' => 'Organisasi low block', 'duration' => '15 menit'],
                    ['name' => 'Recovery run & covering', 'duration' => '15 menit'],
                ],
            ];

        $trendAssessments = SkillAssessment::whereIn('player_id', $players->pluck('id'))
            ->orderBy('assessed_at')
            ->get()
            ->groupBy(fn ($a) => $a->assessed_at->format('M'))
            ->map(fn ($grp) => (int) round($grp->avg('overall_score')));

        $trendLabels = $trendAssessments->keys()->values()->all() ?: ['P1', 'P2', 'P3', 'P4', 'P5'];
        $trendValues = $trendAssessments->values()->all() ?: [68, 74, 78, 81, max(75, $avgTeamScore)];

        return view('livewire.coach.dashboard', [
            'schedules' => $schedules,
            'featuredPlay' => $featuredPlay,
            'totalPlayers' => $totalPlayers,
            'avgTeamScore' => $avgTeamScore,
            'upcomingCount' => $upcomingCount,
            'winRate' => $winRate,
            'aiFocus' => $aiFocus,
            'trendLabels' => $trendLabels,
            'trendValues' => $trendValues,
        ])->layoutData(['header' => 'Coach Dashboard']);
    }
}
