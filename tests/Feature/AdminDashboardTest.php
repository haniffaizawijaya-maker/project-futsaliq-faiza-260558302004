<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_dashboard_section_renders_without_errors(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'coach']);
        User::factory()->create(['role' => 'player']);

        $sections = [
            'overview', 'players', 'coaches', 'teams', 'matches',
            'ai-analysis', 'monitoring', 'ranking', 'training',
            'notifications', 'feedback', 'analytics', 'logs', 'security', 'settings',
        ];

        foreach ($sections as $section) {
            $this->actingAs($admin)
                ->get(route('admin.dashboard', ['section' => $section]))
                ->assertOk();
        }
    }

    public function test_admin_can_create_player_and_generate_demo_ai_analysis(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $player = User::factory()->create(['role' => 'player']);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->set('playerName', 'Pemain Uji')
            ->set('playerEmail', 'uji@futsaliq.id')
            ->set('playerPosition', 'Pivot')
            ->call('savePlayer')
            ->assertHasNoErrors();

        $this->assertTrue(User::where('email', 'uji@futsaliq.id')->exists());

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->set('selectedAiPlayerId', $player->id)
            ->call('generateDemoAiAnalysis')
            ->assertHasNoErrors();
    }
}
