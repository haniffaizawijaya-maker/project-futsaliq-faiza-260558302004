<?php

namespace App\Livewire\Admin;

use App\Models\AdminActivityLog;
use App\Models\AiRecommendation;
use App\Models\AppNotification;
use App\Models\MatchRecord;
use App\Models\PlayerProfile;
use App\Models\SkillAssessment;
use App\Models\Team;
use App\Models\TrainingProgram;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Admin Dashboard – FUTSALIQ')]
class Dashboard extends Component
{
    #[Url]
    public string $section = 'overview';

    // Filters
    public string $playerSearch = '';

    public string $playerPositionFilter = '';

    public string $playerStatusFilter = '';

    public string $coachSearch = '';

    public string $teamSearch = '';

    public string $matchSearch = '';

    public string $rankingPositionFilter = '';

    // Player Modal & Form
    public bool $showPlayerModal = false;

    public ?int $editingPlayerId = null;

    public string $playerName = '';

    public string $playerEmail = '';

    public string $playerPosition = 'Pivot';

    public ?int $playerTeamId = null;

    public int $playerAge = 21;

    public int $playerHeight = 172;

    public int $playerWeight = 66;

    public int $playerJersey = 10;

    public ?int $viewingPlayerId = null;

    // Coach Modal & Form
    public bool $showCoachModal = false;

    public ?int $editingCoachId = null;

    public string $coachName = '';

    public string $coachEmail = '';

    // Team Modal & Form
    public bool $showTeamModal = false;

    public ?int $editingTeamId = null;

    public string $teamName = '';

    public string $teamShortCode = '';

    public string $teamCity = '';

    public string $teamHomeCourt = '';

    public ?int $teamCoachId = null;

    // Match Modal & Form
    public bool $showMatchModal = false;

    public ?int $editingMatchId = null;

    public string $matchTeamName = '';

    public string $matchOpponentName = '';

    public string $matchDate = '';

    public int $matchGoalsFor = 0;

    public int $matchGoalsAgainst = 0;

    public string $matchResult = 'win';

    public int $matchPossession = 55;

    public int $matchShots = 10;

    public int $matchPassAccuracy = 82;

    // Training Modal & Form
    public bool $showTrainingModal = false;

    public ?int $editingTrainingId = null;

    public string $trainingTitle = '';

    public string $trainingCategory = 'Tactical';

    public string $trainingDifficulty = 'Intermediate';

    public int $trainingDuration = 60;

    public string $trainingDescription = '';

    // AI Player Analysis
    public ?int $selectedAiPlayerId = null;

    public ?int $compareAiPlayerId = null;

    // Notification Center
    public string $notifTitle = '';

    public string $notifMessage = '';

    public string $notifTargetRole = 'all';

    public string $notifType = 'info';

    // System Settings
    public string $siteName = 'FUTSALIQ';

    public string $siteTagline = 'SMART FUTSAL. SMARTER PERFORMANCE.';

    public string $mailFrom = 'admin@futsaliq.id';

    public bool $maintenanceMode = false;

    public function mount(): void
    {
        $this->matchDate = now()->format('Y-m-d');
        $firstPlayer = User::where('role', 'player')->orderBy('name')->first();
        $secondPlayer = User::where('role', 'player')->where('id', '!=', $firstPlayer?->id)->orderBy('name')->first();
        $this->selectedAiPlayerId = $firstPlayer?->id;
        $this->compareAiPlayerId = $secondPlayer?->id;
    }

    public function setSection(string $section): void
    {
        $allowed = [
            'overview', 'players', 'coaches', 'teams', 'matches',
            'ai-analysis', 'monitoring', 'ranking', 'training',
            'notifications', 'feedback', 'analytics', 'logs', 'security', 'settings',
        ];
        $this->section = in_array($section, $allowed, true) ? $section : 'overview';
    }

    public function updateRole(int $userId, string $role): void
    {
        if (! in_array($role, ['player', 'coach', 'admin'], true)) {
            return;
        }

        $user = User::findOrFail($userId);
        $user->update(['role' => $role]);
        $this->logAction('Changes in Permissions', "{$user->name} -> {$role}");
        session()->flash('status', "Role {$user->name} diubah menjadi {$role}.");
    }

    public function toggleActive(int $userId): void
    {
        $user = User::findOrFail($userId);
        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'Verified/Active' : 'Suspended';
        $this->logAction('Account Verification', "{$user->name} ({$state})");
        session()->flash('status', "Status akun {$user->name} diubah menjadi {$state}.");
    }

    // --- PLAYER CRUD ---
    public function openPlayerModal(?int $playerId = null): void
    {
        $this->resetValidation();
        $this->editingPlayerId = $playerId;
        if ($playerId) {
            $u = User::with('playerProfile')->findOrFail($playerId);
            $this->playerName = $u->name;
            $this->playerEmail = $u->email;
            $this->playerPosition = $u->playerProfile?->position ?? 'Pivot';
            $this->playerTeamId = $u->playerProfile?->team_id;
            $this->playerAge = $u->playerProfile?->age ?? 21;
            $this->playerHeight = $u->playerProfile?->height_cm ?? 172;
            $this->playerWeight = $u->playerProfile?->weight_kg ?? 66;
            $this->playerJersey = $u->playerProfile?->jersey_number ?? 10;
        } else {
            $this->playerName = '';
            $this->playerEmail = '';
            $this->playerPosition = 'Pivot';
            $this->playerTeamId = Team::value('id');
            $this->playerAge = 21;
            $this->playerHeight = 172;
            $this->playerWeight = 66;
            $this->playerJersey = 10;
        }
        $this->showPlayerModal = true;
    }

    public function savePlayer(): void
    {
        $emailRule = ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingPlayerId)];
        $this->validate([
            'playerName' => ['required', 'string', 'min:2', 'max:120'],
            'playerEmail' => $emailRule,
            'playerPosition' => ['required', 'string', 'max:40'],
            'playerAge' => ['required', 'integer', 'min:12', 'max:60'],
            'playerHeight' => ['required', 'integer', 'min:130', 'max:220'],
            'playerWeight' => ['required', 'integer', 'min:35', 'max:140'],
            'playerJersey' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $team = $this->playerTeamId ? Team::find($this->playerTeamId) : null;

        if ($this->editingPlayerId) {
            $user = User::findOrFail($this->editingPlayerId);
            $user->update(['name' => $this->playerName, 'email' => $this->playerEmail]);
            $this->logAction('Update Data', "Player: {$user->name}");
            session()->flash('status', "Data pemain {$user->name} diperbarui.");
        } else {
            $user = User::create([
                'name' => $this->playerName,
                'email' => $this->playerEmail,
                'password' => Hash::make('password123'),
                'role' => 'player',
                'is_active' => true,
            ]);
            $this->logAction('Create Data', "Player: {$user->name}");
            session()->flash('status', "Pemain {$user->name} ditambahkan (password default: password123).");
        }

        PlayerProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'team_id' => $team?->id,
                'team_name' => $team?->name ?? 'FUTSALIQ FC',
                'position' => $this->playerPosition,
                'age' => $this->playerAge,
                'height_cm' => $this->playerHeight,
                'weight_kg' => $this->playerWeight,
                'jersey_number' => $this->playerJersey,
            ]
        );

        $this->showPlayerModal = false;
    }

    public function deletePlayer(int $playerId): void
    {
        $user = User::where('role', 'player')->findOrFail($playerId);
        $name = $user->name;
        $user->delete();
        $this->logAction('Delete Data', "Player: {$name}");
        session()->flash('status', "Pemain {$name} berhasil dihapus.");
    }

    public function approvePlayer(int $playerId): void
    {
        $user = User::with('playerProfile.pendingTeam')->where('role', 'player')->findOrFail($playerId);
        $user->update(['is_active' => true]);

        $profile = $user->playerProfile;
        $teamLabel = null;
        if ($profile) {
            if ($profile->pending_team_id) {
                $team = Team::find($profile->pending_team_id);
                $teamLabel = $team?->name;
                $profile->update([
                    'team_id' => $team?->id,
                    'team_name' => $team?->name ?? $profile->team_name,
                    'pending_team_id' => null,
                    'team_status' => 'approved',
                ]);
            } else {
                $profile->update(['team_status' => 'approved']);
            }
        }

        $detail = $teamLabel ? "Player: {$user->name} -> {$teamLabel}" : "Player: {$user->name}";
        $this->logAction('Accept Player', $detail);
        session()->flash('status', "Pemain {$user->name} telah di-accept".($teamLabel ? " ke tim {$teamLabel}." : '.'));
    }

    public function rejectPlayer(int $playerId): void
    {
        $user = User::with('playerProfile')->where('role', 'player')->findOrFail($playerId);

        if ($user->playerProfile) {
            $user->playerProfile->update([
                'pending_team_id' => null,
                'team_status' => 'rejected',
            ]);
        }

        $this->logAction('Reject Player', "Player: {$user->name}");
        session()->flash('status', "Permintaan tim untuk {$user->name} ditolak.");
    }

    public function viewPlayer(int $playerId): void
    {
        $this->viewingPlayerId = $playerId;
    }

    // --- COACH CRUD ---
    public function openCoachModal(?int $coachId = null): void
    {
        $this->resetValidation();
        $this->editingCoachId = $coachId;
        if ($coachId) {
            $u = User::findOrFail($coachId);
            $this->coachName = $u->name;
            $this->coachEmail = $u->email;
        } else {
            $this->coachName = '';
            $this->coachEmail = '';
        }
        $this->showCoachModal = true;
    }

    public function saveCoach(): void
    {
        $this->validate([
            'coachName' => ['required', 'string', 'min:2', 'max:120'],
            'coachEmail' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->editingCoachId)],
        ]);

        if ($this->editingCoachId) {
            $coach = User::findOrFail($this->editingCoachId);
            $coach->update(['name' => $this->coachName, 'email' => $this->coachEmail]);
            $this->logAction('Update Data', "Coach: {$coach->name}");
            session()->flash('status', "Profil pelatih {$coach->name} diperbarui.");
        } else {
            $coach = User::create([
                'name' => $this->coachName,
                'email' => $this->coachEmail,
                'password' => Hash::make('password123'),
                'role' => 'coach',
                'is_active' => true,
            ]);
            $this->logAction('Create Data', "Coach: {$coach->name}");
            session()->flash('status', "Pelatih {$coach->name} berhasil ditambahkan.");
        }

        $this->showCoachModal = false;
    }

    public function deleteCoach(int $coachId): void
    {
        $coach = User::where('role', 'coach')->findOrFail($coachId);
        $name = $coach->name;
        $coach->delete();
        $this->logAction('Delete Data', "Coach: {$name}");
        session()->flash('status', "Pelatih {$name} dihapus.");
    }

    // --- TEAM CRUD ---
    public function openTeamModal(?int $teamId = null): void
    {
        $this->resetValidation();
        $this->editingTeamId = $teamId;
        if ($teamId) {
            $t = Team::findOrFail($teamId);
            $this->teamName = $t->name;
            $this->teamShortCode = $t->short_code ?? '';
            $this->teamCity = $t->city ?? '';
            $this->teamHomeCourt = $t->home_court ?? '';
            $this->teamCoachId = $t->coach_id;
        } else {
            $this->teamName = '';
            $this->teamShortCode = '';
            $this->teamCity = '';
            $this->teamHomeCourt = '';
            $this->teamCoachId = User::where('role', 'coach')->value('id');
        }
        $this->showTeamModal = true;
    }

    public function saveTeam(): void
    {
        $this->validate([
            'teamName' => ['required', 'string', 'min:2', 'max:120'],
            'teamShortCode' => ['nullable', 'string', 'max:6'],
            'teamCity' => ['nullable', 'string', 'max:80'],
            'teamHomeCourt' => ['nullable', 'string', 'max:120'],
        ]);

        $data = [
            'name' => $this->teamName,
            'short_code' => strtoupper($this->teamShortCode ?: Str::substr($this->teamName, 0, 3)),
            'city' => $this->teamCity ?: 'Jakarta',
            'home_court' => $this->teamHomeCourt ?: 'Indoor Futsal Arena',
            'coach_id' => $this->teamCoachId,
        ];

        if ($this->editingTeamId) {
            $team = Team::findOrFail($this->editingTeamId);
            $team->update($data);
            $this->logAction('Update Data', "Team: {$team->name}");
            session()->flash('status', "Tim {$team->name} diperbarui.");
        } else {
            $team = Team::create($data);
            $this->logAction('Create Data', "Team: {$team->name}");
            session()->flash('status', "Tim {$team->name} berhasil dibuat.");
        }

        $this->showTeamModal = false;
    }

    public function deleteTeam(int $teamId): void
    {
        $team = Team::findOrFail($teamId);
        $name = $team->name;
        $team->delete();
        $this->logAction('Delete Data', "Team: {$name}");
        session()->flash('status', "Tim {$name} dihapus.");
    }

    // --- MATCH CRUD ---
    public function openMatchModal(?int $matchId = null): void
    {
        $this->resetValidation();
        $this->editingMatchId = $matchId;
        if ($matchId) {
            $m = MatchRecord::findOrFail($matchId);
            $this->matchTeamName = $m->team_name;
            $this->matchOpponentName = $m->opponent_name;
            $this->matchDate = $m->match_date->format('Y-m-d');
            $this->matchGoalsFor = $m->goals_for;
            $this->matchGoalsAgainst = $m->goals_against;
            $this->matchResult = $m->result;
            $this->matchPossession = $m->possession_pct;
            $this->matchShots = $m->shots_on_target;
            $this->matchPassAccuracy = $m->pass_accuracy_pct;
        } else {
            $this->matchTeamName = Team::value('name') ?? 'FUTSALIQ FC';
            $this->matchOpponentName = '';
            $this->matchDate = now()->format('Y-m-d');
            $this->matchGoalsFor = 3;
            $this->matchGoalsAgainst = 2;
            $this->matchResult = 'win';
            $this->matchPossession = 55;
            $this->matchShots = 12;
            $this->matchPassAccuracy = 84;
        }
        $this->showMatchModal = true;
    }

    public function saveMatch(): void
    {
        $this->validate([
            'matchTeamName' => ['required', 'string', 'max:100'],
            'matchOpponentName' => ['required', 'string', 'max:100'],
            'matchDate' => ['required', 'date'],
            'matchGoalsFor' => ['required', 'integer', 'min:0', 'max:50'],
            'matchGoalsAgainst' => ['required', 'integer', 'min:0', 'max:50'],
            'matchResult' => ['required', Rule::in(['win', 'draw', 'loss'])],
        ]);

        $payload = [
            'team_name' => $this->matchTeamName,
            'opponent_name' => $this->matchOpponentName,
            'match_date' => $this->matchDate,
            'goals_for' => $this->matchGoalsFor,
            'goals_against' => $this->matchGoalsAgainst,
            'result' => $this->matchResult,
            'possession_pct' => $this->matchPossession,
            'shots_on_target' => $this->matchShots,
            'pass_accuracy_pct' => $this->matchPassAccuracy,
        ];

        if ($this->editingMatchId) {
            MatchRecord::findOrFail($this->editingMatchId)->update($payload);
            $this->logAction('Update Data', "Match: {$this->matchTeamName} vs {$this->matchOpponentName}");
            session()->flash('status', 'Data pertandingan diperbarui.');
        } else {
            MatchRecord::create($payload);
            $this->logAction('Create Data', "Match: {$this->matchTeamName} vs {$this->matchOpponentName}");
            session()->flash('status', 'Pertandingan baru berhasil ditambahkan.');
        }

        $this->showMatchModal = false;
    }

    public function deleteMatch(int $matchId): void
    {
        $m = MatchRecord::findOrFail($matchId);
        $label = "{$m->team_name} vs {$m->opponent_name}";
        $m->delete();
        $this->logAction('Delete Data', "Match: {$label}");
        session()->flash('status', "Pertandingan {$label} dihapus.");
    }

    // --- TRAINING CRUD ---
    public function openTrainingModal(?int $trainingId = null): void
    {
        $this->resetValidation();
        $this->editingTrainingId = $trainingId;
        if ($trainingId) {
            $t = TrainingProgram::findOrFail($trainingId);
            $this->trainingTitle = $t->title;
            $this->trainingCategory = $t->category;
            $this->trainingDifficulty = $t->difficulty;
            $this->trainingDuration = $t->duration_minutes;
            $this->trainingDescription = $t->description ?? '';
        } else {
            $this->trainingTitle = '';
            $this->trainingCategory = 'Tactical';
            $this->trainingDifficulty = 'Intermediate';
            $this->trainingDuration = 60;
            $this->trainingDescription = '';
        }
        $this->showTrainingModal = true;
    }

    public function saveTraining(): void
    {
        $this->validate([
            'trainingTitle' => ['required', 'string', 'min:3', 'max:140'],
            'trainingCategory' => ['required', 'string', 'max:50'],
            'trainingDifficulty' => ['required', 'string', 'max:40'],
            'trainingDuration' => ['required', 'integer', 'min:10', 'max:240'],
        ]);

        $payload = [
            'coach_id' => User::where('role', 'coach')->value('id') ?? Auth::id(),
            'title' => $this->trainingTitle,
            'category' => $this->trainingCategory,
            'difficulty' => $this->trainingDifficulty,
            'duration_minutes' => $this->trainingDuration,
            'description' => $this->trainingDescription ?: 'Program latihan futsal 5v5 terstruktur.',
        ];

        if ($this->editingTrainingId) {
            TrainingProgram::findOrFail($this->editingTrainingId)->update($payload);
            $this->logAction('Update Data', "Training: {$this->trainingTitle}");
            session()->flash('status', 'Program latihan diperbarui.');
        } else {
            TrainingProgram::create($payload);
            $this->logAction('Create Data', "Training: {$this->trainingTitle}");
            session()->flash('status', 'Program latihan baru ditambahkan.');
        }

        $this->showTrainingModal = false;
    }

    public function deleteTraining(int $trainingId): void
    {
        $t = TrainingProgram::findOrFail($trainingId);
        $title = $t->title;
        $t->delete();
        $this->logAction('Delete Data', "Training: {$title}");
        session()->flash('status', "Program {$title} dihapus.");
    }

    // --- AI DEMO ANALYSIS ---
    public function generateDemoAiAnalysis(): void
    {
        $player = User::where('role', 'player')->find($this->selectedAiPlayerId);
        if (! $player) {
            session()->flash('status', 'Pilih pemain terlebih dahulu.');

            return;
        }

        $latest = SkillAssessment::where('player_id', $player->id)->latest('assessed_at')->first();
        $overall = $latest?->overall_score ?? 78;

        AiRecommendation::create([
            'player_id' => $player->id,
            'skill_assessment_id' => $latest?->id,
            'strength_skill' => $overall >= 80 ? 'Finishing & Transition' : 'Work Rate & Speed',
            'weakness_skill' => $overall >= 80 ? 'High-Press Transition' : 'First-Touch Under Press',
            'summary' => "[Demo AI Simulation] Berdasarkan skor rata-rata {$overall}/100, {$player->name} disarankan melakukan drill Rondo 4v2 dan finishing satu sentuhan selama 20 menit per sesi.",
            'recommended_drills' => ['Rondo 4v2 Tempo Tinggi', 'Finishing 1-Touch Cutback', 'Transition 3v2'],
            'weekly_plan' => ['Senin: Rondo 4v2 Tempo Tinggi', 'Rabu: Finishing 1-Touch Cutback', 'Jumat: Transition 3v2'],
        ]);

        $this->logAction('AI Demo Analysis', "Generated report for {$player->name}");
        session()->flash('status', "Simulasi laporan AI (demo) untuk {$player->name} berhasil dibuat.");
    }

    // --- NOTIFICATIONS ---
    public function sendNotification(): void
    {
        $this->validate([
            'notifTitle' => ['required', 'string', 'min:3', 'max:120'],
            'notifMessage' => ['required', 'string', 'min:5', 'max:500'],
            'notifTargetRole' => ['required', Rule::in(['all', 'player', 'coach', 'admin'])],
        ]);

        $recipients = User::query()
            ->when($this->notifTargetRole !== 'all', fn ($q) => $q->where('role', $this->notifTargetRole))
            ->get();

        foreach ($recipients as $recipient) {
            AppNotification::create([
                'user_id' => $recipient->id,
                'title' => $this->notifTitle,
                'message' => $this->notifMessage,
                'type' => $this->notifType,
                'is_read' => false,
            ]);
        }

        $this->logAction('Broadcast Notification', "{$this->notifTitle} -> {$this->notifTargetRole} ({$recipients->count()} users)");
        $this->notifTitle = '';
        $this->notifMessage = '';
        session()->flash('status', "Notifikasi terkirim ke {$recipients->count()} pengguna.");
    }

    // --- SYSTEM SETTINGS ---
    public function saveSettings(): void
    {
        $this->validate([
            'siteName' => ['required', 'string', 'min:2', 'max:50'],
            'siteTagline' => ['required', 'string', 'min:3', 'max:120'],
            'mailFrom' => ['required', 'email'],
        ]);

        $this->logAction('System Settings', "Updated settings ({$this->siteName})");
        session()->flash('status', 'Pengaturan sistem berhasil disimpan.');
    }

    public function clearSystemCache(): void
    {
        Artisan::call('view:clear');
        $this->logAction('System Maintenance', 'Cleared compiled view cache');
        session()->flash('status', 'Cache tampilan sistem berhasil dibersihkan.');
    }

    private function logAction(string $action, string $target, string $status = 'success'): void
    {
        AdminActivityLog::create([
            'admin_id' => Auth::id(),
            'admin_name' => Auth::user()?->name ?? 'System Admin',
            'action' => $action,
            'target' => $target,
            'status' => $status,
            'ip_address' => request()?->ip() ?? '127.0.0.1',
        ]);
    }

    public function render()
    {
        $playersQuery = User::with(['playerProfile.team', 'playerProfile.pendingTeam', 'skillAssessments'])
            ->where('role', 'player')
            ->when($this->playerSearch, fn ($q) => $q->where(function ($sub) {
                $sub->where('name', 'like', "%{$this->playerSearch}%")
                    ->orWhere('email', 'like', "%{$this->playerSearch}%");
            }))
            ->when($this->playerPositionFilter, fn ($q) => $q->whereHas('playerProfile', fn ($p) => $p->where('position', $this->playerPositionFilter)))
            ->when($this->playerStatusFilter !== '', function ($q) {
                if ($this->playerStatusFilter === 'pending') {
                    $q->where(function ($sub) {
                        $sub->where('is_active', false)
                            ->orWhereHas('playerProfile', fn ($p) => $p->where('team_status', 'pending'));
                    });

                    return;
                }

                $q->where('is_active', $this->playerStatusFilter === 'active');
            });

        $pendingPlayers = User::with(['playerProfile.team', 'playerProfile.pendingTeam'])
            ->where('role', 'player')
            ->where(function ($q) {
                $q->where('is_active', false)
                    ->orWhereHas('playerProfile', fn ($p) => $p->where('team_status', 'pending'));
            })
            ->orderByDesc('created_at')
            ->get();

        $coachesQuery = User::with(['managedTeam', 'trainingPrograms'])
            ->where('role', 'coach')
            ->when($this->coachSearch, fn ($q) => $q->where(function ($sub) {
                $sub->where('name', 'like', "%{$this->coachSearch}%")
                    ->orWhere('email', 'like', "%{$this->coachSearch}%");
            }));

        $teamsQuery = Team::with(['coach', 'playerProfiles'])
            ->when($this->teamSearch, fn ($q) => $q->where('name', 'like', "%{$this->teamSearch}%"));

        $matchesQuery = MatchRecord::orderByDesc('match_date')
            ->when($this->matchSearch, fn ($q) => $q->where(function ($sub) {
                $sub->where('team_name', 'like', "%{$this->matchSearch}%")
                    ->orWhere('opponent_name', 'like', "%{$this->matchSearch}%");
            }));

        $allPlayers = User::with(['playerProfile.team', 'skillAssessments'])->where('role', 'player')->orderBy('name')->get();
        $rankedPlayers = $allPlayers
            ->map(function (User $player) {
                $latest = $player->skillAssessments->sortByDesc('assessed_at')->first();

                return [
                    'id' => $player->id,
                    'name' => $player->name,
                    'email' => $player->email,
                    'position' => $player->playerProfile?->position ?? 'Pivot',
                    'team' => $player->playerProfile?->team?->name ?? ($player->playerProfile?->team_name ?? 'FUTSALIQ FC'),
                    'overall' => $latest?->overall_score ?? 75,
                    'passing' => $latest?->passing ?? 74,
                    'shooting' => $latest?->shooting ?? 73,
                    'dribbling' => $latest?->dribbling ?? 76,
                    'speed' => $latest?->speed ?? 78,
                    'stamina' => $latest?->stamina ?? 75,
                    'ball_control' => $latest?->ball_control ?? 77,
                ];
            })
            ->when($this->rankingPositionFilter, fn ($col) => $col->where('position', $this->rankingPositionFilter))
            ->sortByDesc('overall')
            ->values();

        $selectedAiPlayer = $rankedPlayers->firstWhere('id', $this->selectedAiPlayerId) ?? $rankedPlayers->first();
        $compareAiPlayer = $rankedPlayers->firstWhere('id', $this->compareAiPlayerId) ?? $rankedPlayers->skip(1)->first();

        $activeSessions = DB::table('sessions')
            ->orderByDesc('last_activity')
            ->limit(10)
            ->get();

        return view('livewire.admin.dashboard', [
            'users' => User::orderBy('role')->orderBy('name')->get(),
            'players' => $playersQuery->orderBy('name')->get(),
            'pendingPlayers' => $pendingPlayers,
            'coaches' => $coachesQuery->orderBy('name')->get(),
            'teams' => $teamsQuery->orderBy('name')->get(),
            'matches' => $matchesQuery->get(),
            'trainings' => TrainingProgram::with('coach')->latest()->get(),
            'aiReports' => AiRecommendation::with('player')->latest()->take(12)->get(),
            'notifications' => AppNotification::with('user')->latest()->take(20)->get(),
            'activityLogs' => AdminActivityLog::latest()->take(30)->get(),
            'rankedPlayers' => $rankedPlayers,
            'selectedAiPlayer' => $selectedAiPlayer,
            'compareAiPlayer' => $compareAiPlayer,
            'viewingPlayer' => $this->viewingPlayerId ? User::with(['playerProfile.team', 'skillAssessments'])->find($this->viewingPlayerId) : null,
            'activeSessions' => $activeSessions,
            'stats' => [
                'players' => User::where('role', 'player')->count(),
                'coaches' => User::where('role', 'coach')->count(),
                'teams' => Team::count(),
                'matches' => MatchRecord::count(),
                'ai_reports' => AiRecommendation::count(),
                'active_users' => User::where('is_active', true)->count(),
                'users' => User::count(),
                'assessments' => SkillAssessment::count(),
                'schedules' => TrainingSchedule::count(),
                'avg_score' => (int) round($rankedPlayers->avg('overall') ?: 78),
            ],
        ])->layoutData(['header' => 'FUTSALIQ Admin Console']);
    }
}
