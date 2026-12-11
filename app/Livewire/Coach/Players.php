<?php

namespace App\Livewire\Coach;

use App\Models\PlayerProfile;
use App\Models\Team;
use App\Models\User;
use App\Services\PlayerCardImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Daftar Pemain – FUTSALIQ')]
class Players extends Component
{
    use WithFileUploads;

    public string $search = '';

    public string $positionFilter = '';

    public string $name = '';

    public string $position = 'Flank Kanan';

    public int $jersey_number = 10;

    public mixed $photo = null;

    public bool $showModal = false;

    private function resolveCoachTeam(): ?Team
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return null;
        }

        return $user->managedTeam ?? Team::create([
            'name' => 'Tim '.$user->name,
            'short_code' => strtoupper(substr(preg_replace('/\s+/', '', $user->name), 0, 3)),
            'city' => 'Indonesia',
            'home_court' => 'GOR Futsal Indoor',
            'coach_id' => $user->id,
        ]);
    }

    public function createPlayer(PlayerCardImageService $imageService): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'in:Kiper,Anchor,Flank Kanan,Flank Kiri,Pivot'],
            'jersey_number' => ['required', 'integer', 'min:1', 'max:99'],
            'photo' => ['nullable', 'image', 'max:12288'],
        ]);

        $team = $this->resolveCoachTeam();
        $avatarPath = $this->photo ? $imageService->processAndStore($this->photo) : null;
        $generatedEmail = Str::slug($validated['name'] ?: 'pemain').'-'.Str::lower(Str::random(6)).'@player.futsaliq.local';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $generatedEmail,
            'password' => Hash::make('password'),
            'role' => 'player',
        ]);

        PlayerProfile::create([
            'user_id' => $user->id,
            'team_id' => $team?->id,
            'position' => $validated['position'],
            'jersey_number' => $validated['jersey_number'],
            'team_name' => $team?->name ?? 'FUTSALIQ United',
            'avatar_path' => $avatarPath,
        ]);

        $this->reset(['name', 'position', 'jersey_number', 'photo', 'showModal']);
        session()->flash('status', 'Anggota pemain baru berhasil ditambahkan ke tim Anda!');
    }

    public function deletePlayer(int $playerId): void
    {
        $team = $this->resolveCoachTeam();

        $player = User::where('role', 'player')
            ->when($team, fn ($q) => $q->whereHas('playerProfile', fn ($p) => $p->where('team_id', $team->id)))
            ->findOrFail($playerId);

        $avatarPath = $player->playerProfile?->avatar_path;
        if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
            Storage::disk('public')->delete($avatarPath);
        }

        $player->delete();
        session()->flash('status', 'Data pemain berhasil dihapus.');
    }

    public function render()
    {
        $team = $this->resolveCoachTeam();

        $players = User::where('role', 'player')
            ->with(['playerProfile', 'latestAssessment'])
            ->when($team, fn ($q) => $q->whereHas('playerProfile', fn ($p) => $p->where('team_id', $team->id)))
            ->when($this->search, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->search}%")
                        ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->when($this->positionFilter, function ($q) {
                $q->whereHas('playerProfile', fn ($p) => $p->where('position', 'like', "%{$this->positionFilter}%"));
            })
            ->orderBy('name')
            ->get();

        return view('livewire.coach.players', [
            'players' => $players,
            'team' => $team,
        ])->layoutData(['header' => 'Daftar Pemain Skuad']);
    }
}
