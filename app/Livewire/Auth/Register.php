<?php

namespace App\Livewire\Auth;

use App\Models\PlayerProfile;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Daftar Tim & Akun – FUTSALIQ')]
class Register extends Component
{
    public string $mode = 'team';

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    // Player fields
    public ?int $team_id = null;

    public string $position = 'Flank Kanan';

    public int $jersey_number = 10;

    // Team fields
    public string $team_name = '';

    public string $short_code = '';

    public string $city = '';

    public string $home_court = '';

    public ?string $pendingNotice = null;

    public function mount(): void
    {
        $this->team_id = Team::first()?->id;
    }

    public function setMode(string $mode): void
    {
        if (in_array($mode, ['team', 'player', 'coach'], true)) {
            $this->mode = $mode;
            $this->pendingNotice = null;
            $this->resetValidation();
        }
    }

    public function register(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];

        if ($this->mode === 'team') {
            $rules['team_name'] = ['required', 'string', 'max:120'];
            $rules['short_code'] = ['nullable', 'string', 'max:10'];
            $rules['city'] = ['nullable', 'string', 'max:100'];
            $rules['home_court'] = ['nullable', 'string', 'max:150'];
        } elseif ($this->mode === 'player') {
            $rules['team_id'] = ['required', 'exists:teams,id'];
            $rules['position'] = ['required', 'in:Kiper,Anchor,Flank Kanan,Flank Kiri,Pivot'];
            $rules['jersey_number'] = ['required', 'integer', 'min:1', 'max:99'];
        }

        $validated = $this->validate($rules);

        $role = $this->mode === 'player' ? 'player' : 'coach';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'is_active' => $this->mode !== 'player',
        ]);

        if ($this->mode === 'team') {
            Team::create([
                'name' => $validated['team_name'],
                'short_code' => strtoupper($validated['short_code'] ?: substr(preg_replace('/\s+/', '', $validated['team_name']), 0, 3)),
                'city' => $validated['city'] ?: 'Indonesia',
                'home_court' => $validated['home_court'] ?: 'GOR Futsal Indoor',
                'coach_id' => $user->id,
            ]);
        } elseif ($this->mode === 'coach') {
            Team::create([
                'name' => 'Tim '.$validated['name'],
                'short_code' => strtoupper(substr(preg_replace('/\s+/', '', $validated['name']), 0, 3)),
                'city' => 'Indonesia',
                'home_court' => 'GOR Futsal Indoor',
                'coach_id' => $user->id,
            ]);
        } elseif ($this->mode === 'player') {
            $team = Team::findOrFail($validated['team_id']);

            PlayerProfile::create([
                'user_id' => $user->id,
                'team_id' => null,
                'pending_team_id' => $team->id,
                'team_status' => 'pending',
                'position' => $validated['position'],
                'jersey_number' => $validated['jersey_number'],
                'team_name' => $team->name,
            ]);

            $this->pendingNotice = "Pendaftaran berhasil! Akun dan permintaan bergabung ke tim {$team->name} sedang menunggu persetujuan (accept) dari Admin.";
            $this->reset(['name', 'email', 'password', 'password_confirmation']);

            return;
        }

        Auth::login($user);
        session()->regenerate();

        $this->redirect($user->dashboardRoute(), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register', [
            'teams' => Team::orderBy('name')->get(),
        ]);
    }
}
