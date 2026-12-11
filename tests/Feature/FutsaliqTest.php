<?php

namespace Tests\Feature;

use App\Livewire\AiTrainerPage;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Coach\Board as CoachBoard;
use App\Livewire\Coach\Dashboard as CoachDashboard;
use App\Livewire\Coach\Players as CoachPlayers;
use App\Livewire\DefensivePlaybookPage;
use App\Livewire\SkillAssessmentPage;
use App\Livewire\TacticalPlaybookPage;
use App\Livewire\TacticalPlayDetailPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FutsaliqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Train Smarter.');
        $response->assertSee('FUTSAL');
    }

    public function test_demo_login_redirects_player_coach_and_admin_correctly(): void
    {
        Livewire::test(Login::class)
            ->call('demoLogin', 'player')
            ->assertRedirect(route('player.dashboard'));

        $this->post('/logout');

        Livewire::test(Login::class)
            ->call('demoLogin', 'coach')
            ->assertRedirect(route('coach.dashboard'));

        $this->post('/logout');

        Livewire::test(Login::class)
            ->call('demoLogin', 'admin')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_role_authorization_blocks_player_from_coach_and_admin_routes(): void
    {
        $player = User::where('email', 'player@futsaliq.id')->firstOrFail();

        $this->actingAs($player)
            ->get(route('player.dashboard'))
            ->assertStatus(200);

        $this->actingAs($player)
            ->get(route('coach.dashboard'))
            ->assertStatus(403);

        $this->actingAs($player)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);
    }

    public function test_skill_assessment_saves_and_generates_ai_recommendation(): void
    {
        $player = User::where('email', 'player@futsaliq.id')->firstOrFail();

        Livewire::actingAs($player)
            ->test(SkillAssessmentPage::class)
            ->set('passing', 88)
            ->set('shooting', 76)
            ->set('dribbling', 92)
            ->set('speed', 80)
            ->set('stamina', 62)
            ->set('ball_control', 86)
            ->call('saveAssessment')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('skill_assessments', [
            'player_id' => $player->id,
            'passing' => 88,
            'stamina' => 62,
        ]);

        $this->assertDatabaseHas('ai_recommendations', [
            'player_id' => $player->id,
            'weakness_skill' => 'Stamina (62/100)',
        ]);
    }

    public function test_ai_chatbot_responds_to_player_question(): void
    {
        $player = User::where('email', 'player@futsaliq.id')->firstOrFail();

        Livewire::actingAs($player)
            ->test(AiTrainerPage::class)
            ->set('messageInput', 'Analisis kelemahan saya')
            ->call('sendMessage')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('ai_conversations', [
            'user_id' => $player->id,
            'role' => 'user',
            'message' => 'Analisis kelemahan saya',
        ]);
    }

    public function test_export_csv_downloads_report(): void
    {
        $player = User::where('email', 'player@futsaliq.id')->firstOrFail();

        $response = $this->actingAs($player)->get(route('report.export'));

        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=futsaliq-performance-report.csv');
    }

    public function test_coach_board_supports_drag_and_drop_and_formations(): void
    {
        $coach = User::where('email', 'coach@futsaliq.id')->firstOrFail();
        $player = User::where('email', 'player@futsaliq.id')->firstOrFail();

        Livewire::actingAs($coach)
            ->test(CoachBoard::class)
            ->call('applyFormation', '4-0')
            ->assertSet('activeFormation', '4-0')
            ->call('updatePlayerPosition', $player->id, 65.5, 42.0)
            ->assertSet("positions.{$player->id}", ['x' => 65.5, 'y' => 42.0])
            ->call('updateOpponentPosition', 'L2', 78.0, 28.0)
            ->assertSet('opponentPositions.L2', ['x' => 78.0, 'y' => 28.0])
            ->call('updateBallPosition', 72.0, 35.0)
            ->assertSet('ballPosition', ['x' => 72.0, 'y' => 35.0])
            ->call('addTacticalLine', 'pass', 20.0, 50.0, 60.0, 30.0)
            ->call('addTacticalLine', 'shoot', 60.0, 30.0, 92.0, 48.0)
            ->assertCount('tacticalLines', 2)
            ->call('undoTacticalLine')
            ->assertCount('tacticalLines', 1);
    }

    public function test_team_registration_creates_team_and_coach_account(): void
    {
        Livewire::test(Register::class)
            ->call('setMode', 'team')
            ->set('team_name', 'Garuda Futsal Club')
            ->set('short_code', 'GFC')
            ->set('city', 'Bandung')
            ->set('home_court', 'GOR C-Tra Arena')
            ->set('name', 'Coach Dimas')
            ->set('email', 'dimas.coach@futsaliq.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('coach.dashboard'));

        $this->assertDatabaseHas('teams', [
            'name' => 'Garuda Futsal Club',
            'short_code' => 'GFC',
            'city' => 'Bandung',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'dimas.coach@futsaliq.id',
            'role' => 'coach',
        ]);
    }

    public function test_tactics_2d_animation_studio_loads_for_authenticated_users(): void
    {
        $coach = User::where('email', 'coach@futsaliq.id')->firstOrFail();

        $this->actingAs($coach)
            ->get(route('tactics.video'))
            ->assertStatus(200)
            ->assertSee('Pelajaran Skema');
    }

    public function test_tactical_playbook_catalog_filters_and_detail_schedules_training(): void
    {
        $coach = User::where('email', 'coach@futsaliq.id')->firstOrFail();

        Livewire::actingAs($coach)
            ->test(TacticalPlaybookPage::class)
            ->assertSee('Paralela')
            ->set('search', 'Paralela')
            ->assertSee('Paralela')
            ->assertDontSee('Flying Goalkeeper');

        Livewire::actingAs($coach)
            ->test(TacticalPlayDetailPage::class, ['slug' => 'paralela'])
            ->assertSee('AI TACTICAL ADVISOR')
            ->set('compareSlug', 'wall-pass')
            ->assertSee('Wall Pass')
            ->call('scheduleTraining')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('training_schedules', [
            'title' => 'Latihan Taktik: Paralela',
        ]);
    }

    public function test_defensive_playbook_loads_and_schedules_defense_training(): void
    {
        $coach = User::where('email', 'coach@futsaliq.id')->firstOrFail();

        Livewire::actingAs($coach)
            ->test(DefensivePlaybookPage::class)
            ->assertSee('Man-to-Man Defense')
            ->assertSee('AI DEFENSIVE ADVISOR')
            ->call('selectPlay', 'low-block')
            ->assertSee('Low Block')
            ->call('scheduleDefenseTraining')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('training_schedules', [
            'title' => 'Latihan Defense: Low Block',
        ]);
    }

    public function test_newly_registered_team_starts_with_zero_players_and_can_add_members(): void
    {
        Livewire::test(Register::class)
            ->call('setMode', 'team')
            ->set('team_name', 'Elang Futsal')
            ->set('name', 'Coach Elang')
            ->set('email', 'elang.coach@futsaliq.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('coach.dashboard'));

        $newCoach = User::where('email', 'elang.coach@futsaliq.id')->firstOrFail();

        Livewire::actingAs($newCoach)
            ->test(CoachDashboard::class)
            ->assertSee('Skuad Tim Masih Kosong (0 Pemain)');

        Livewire::actingAs($newCoach)
            ->test(CoachBoard::class)
            ->assertDontSee('Moch. Wildan');

        Livewire::actingAs($newCoach)
            ->test(CoachPlayers::class)
            ->assertSee('Tim Anda belum memiliki anggota pemain')
            ->set('name', 'Budi Santoso')
            ->set('position', 'Pivot')
            ->set('jersey_number', 9)
            ->call('createPlayer')
            ->assertHasNoErrors();

        Livewire::actingAs($newCoach)
            ->test(CoachBoard::class)
            ->assertSee('Budi Santoso')
            ->assertDontSee('Skuad Tim Masih Kosong (0 Pemain)');
    }
}
