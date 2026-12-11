<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Player\Dashboard as PlayerDashboard;
use App\Models\PlayerProfile;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PlayerTeamApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_registers_by_choosing_a_team_and_waits_for_admin_approval_before_login(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $team = Team::create([
            'name' => 'FAIBA',
            'short_code' => 'FAI',
            'city' => 'Bogor',
            'home_court' => 'GOR Futsal',
            'coach_id' => $coach->id,
        ]);

        Livewire::test(Register::class)
            ->call('setMode', 'player')
            ->set('name', 'Budi Santoso')
            ->set('email', 'budi@example.com')
            ->set('team_id', $team->id)
            ->set('position', 'Pivot')
            ->set('jersey_number', 9)
            ->set('password', 'secret123')
            ->set('password_confirmation', 'secret123')
            ->call('register')
            ->assertHasNoErrors();

        $player = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertFalse($player->is_active);
        $this->assertNull($player->playerProfile->team_id);
        $this->assertSame($team->id, $player->playerProfile->pending_team_id);
        $this->assertSame('pending', $player->playerProfile->team_status);
        $this->assertFalse(auth()->check());

        Livewire::test(Login::class)
            ->set('email', 'budi@example.com')
            ->set('password', 'secret123')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertFalse(auth()->check());

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('approvePlayer', $player->id)
            ->assertHasNoErrors();

        $player->refresh();
        $this->assertTrue($player->is_active);
        $this->assertSame($team->id, $player->playerProfile->team_id);
        $this->assertNull($player->playerProfile->pending_team_id);
        $this->assertSame('approved', $player->playerProfile->team_status);

        Livewire::test(Login::class)
            ->set('email', 'budi@example.com')
            ->set('password', 'secret123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('player.dashboard'));
    }

    public function test_logged_in_player_can_request_to_join_another_team_and_waits_for_admin_approval(): void
    {
        $coach = User::factory()->create(['role' => 'coach']);
        $teamA = Team::create(['name' => 'FAIBA', 'short_code' => 'FAI', 'city' => 'Bogor', 'home_court' => 'GOR A', 'coach_id' => $coach->id]);
        $teamB = Team::create(['name' => 'Garuda FC', 'short_code' => 'GFC', 'city' => 'Jakarta', 'home_court' => 'GOR B', 'coach_id' => $coach->id]);

        $player = User::factory()->create(['role' => 'player', 'is_active' => true]);
        PlayerProfile::create([
            'user_id' => $player->id,
            'team_id' => $teamA->id,
            'team_status' => 'approved',
            'position' => 'Anchor',
            'jersey_number' => 4,
            'team_name' => $teamA->name,
        ]);

        Livewire::actingAs($player)
            ->test(PlayerDashboard::class)
            ->set('selectedTeamId', $teamB->id)
            ->call('requestTeam')
            ->assertHasNoErrors();

        $player->refresh();
        $this->assertSame($teamA->id, $player->playerProfile->team_id);
        $this->assertSame($teamB->id, $player->playerProfile->pending_team_id);
        $this->assertSame('pending', $player->playerProfile->team_status);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('approvePlayer', $player->id);

        $player->refresh();
        $this->assertSame($teamB->id, $player->playerProfile->team_id);
        $this->assertNull($player->playerProfile->pending_team_id);
        $this->assertSame('approved', $player->playerProfile->team_status);
    }
}
