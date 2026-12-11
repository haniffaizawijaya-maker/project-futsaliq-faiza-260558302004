<?php

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\AiTrainerPage;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Coach\Board as CoachBoard;
use App\Livewire\Coach\Dashboard as CoachDashboard;
use App\Livewire\Coach\Players as CoachPlayers;
use App\Livewire\DefensivePlaybookPage;
use App\Livewire\Player\Dashboard as PlayerDashboard;
use App\Livewire\SkillAssessmentPage;
use App\Livewire\TacticalPlaybookPage;
use App\Livewire\TacticalPlayDetailPage;
use App\Livewire\TacticsAnimationPage;
use App\Livewire\TrainingPage;
use App\Models\MatchRecord;
use App\Models\SkillAssessment;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalMatches = MatchRecord::count();
    $wins = MatchRecord::where('result', 'win')->count();

    return view('welcome', [
        'stats' => [
            'players' => User::where('role', 'player')->count(),
            'programs' => TrainingProgram::count(),
            'win_rate' => $totalMatches > 0 ? (int) round(($wins / $totalMatches) * 100) : 75,
        ],
    ]);
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->to(Auth::user()->dashboardRoute());
    })->name('dashboard');

    Route::get('/player/dashboard', PlayerDashboard::class)
        ->middleware('role:player,admin')
        ->name('player.dashboard');

    Route::get('/coach/dashboard', CoachDashboard::class)
        ->middleware('role:coach,admin')
        ->name('coach.dashboard');

    Route::get('/coach/board', CoachBoard::class)
        ->middleware('role:coach,admin')
        ->name('coach.board');

    Route::get('/coach/players', CoachPlayers::class)
        ->middleware('role:coach,admin')
        ->name('coach.players');

    Route::get('/admin/dashboard', AdminDashboard::class)
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/assessment', SkillAssessmentPage::class)->name('assessment.index');
    Route::get('/ai-trainer', AiTrainerPage::class)->name('ai.trainer');
    Route::get('/training', TrainingPage::class)->name('training.index');
    Route::get('/playbook', TacticalPlaybookPage::class)->name('playbook.index');
    Route::get('/playbook/{slug}', TacticalPlayDetailPage::class)->name('playbook.show');
    Route::get('/defense-playbook', DefensivePlaybookPage::class)->name('defense.playbook');
    Route::get('/tactics-video', TacticsAnimationPage::class)->name('tactics.video');

    Route::get('/report/export', function () {
        $user = Auth::user();
        $query = SkillAssessment::with('player')->orderByDesc('assessed_at');

        if ($user->isPlayer()) {
            $query->where('player_id', $user->id);
        }

        $rows = $query->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Pemain', 'Passing', 'Shooting', 'Dribbling', 'Speed', 'Stamina', 'Ball Control', 'Overall']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->assessed_at->format('Y-m-d'),
                    $r->player?->name ?? '-',
                    $r->passing,
                    $r->shooting,
                    $r->dribbling,
                    $r->speed,
                    $r->stamina,
                    $r->ball_control,
                    $r->overall_score,
                ]);
            }
            fclose($out);
        }, 'futsaliq-performance-report.csv');
    })->name('report.export');
});
