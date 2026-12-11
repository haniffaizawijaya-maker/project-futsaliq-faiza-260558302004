<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk – FUTSALIQ')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $this->remember)) {
            $this->addError('email', 'Email atau password tidak sesuai.');

            return;
        }

        if (! Auth::user()->is_active) {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            $this->addError('email', 'Akun Anda sedang menunggu persetujuan (accept) Admin atau belum aktif.');

            return;
        }

        session()->regenerate();

        $this->redirect(Auth::user()->dashboardRoute(), navigate: true);
    }

    public function demoLogin(string $role): void
    {
        $email = match ($role) {
            'admin' => 'admin@futsaliq.id',
            'coach' => 'coach@futsaliq.id',
            default => 'player@futsaliq.id',
        };

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->addError('email', 'Akun demo belum tersedia. Jalankan db:seed.');

            return;
        }

        Auth::login($user);
        session()->regenerate();

        $this->redirect($user->dashboardRoute(), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
