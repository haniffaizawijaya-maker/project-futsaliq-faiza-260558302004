<?php

namespace App\Livewire\Coach;

use App\Models\PlayerProfile;
use App\Models\TacticalBoard;
use App\Models\User;
use App\Services\PlayerCardImageService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Coach Board 5v5 – FUTSALIQ')]
class Board extends Component
{
    use WithFileUploads;

    public int $selectedPlayerId = 0;

    /** @var array<int, array{x: float, y: float}> */
    public array $positions = [];

    /** @var array<string, array{x: float, y: float}> */
    public array $opponentPositions = [];

    /** @var array{x: float, y: float} */
    public array $ballPosition = ['x' => 50, 'y' => 50];

    /** @var array<int, array{type: string, x1: float, y1: float, x2: float, y2: float}> */
    public array $tacticalLines = [];

    public string $activeFormation = '3-1';

    public mixed $playerPhoto = null;

    private function coachPlayersQuery()
    {
        $user = Auth::user();
        $team = $user->isAdmin() ? null : $user->managedTeam;

        return User::where('role', 'player')
            ->with(['playerProfile', 'latestAssessment'])
            ->when($team, fn ($q) => $q->whereHas('playerProfile', fn ($p) => $p->where('team_id', $team->id)))
            ->orderBy('id');
    }

    public function mount(): void
    {
        $players = $this->coachPlayersQuery()->get();
        $this->selectedPlayerId = $players->first()?->id ?? 0;

        $board = TacticalBoard::where('user_id', Auth::id())->first();

        if ($board) {
            $this->activeFormation = $board->formation;
            $this->positions = $board->positions ?? [];
            $this->opponentPositions = $board->opponent_positions ?? [];
            $this->ballPosition = $board->ball_position ?? ['x' => 50, 'y' => 50];
            $this->tacticalLines = $board->tactical_lines ?? [];

            return;
        }

        $this->applyFormation('3-1');
    }

    private function persistBoard(): void
    {
        if (! Auth::check()) {
            return;
        }

        TacticalBoard::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'formation' => $this->activeFormation,
                'positions' => $this->positions,
                'opponent_positions' => $this->opponentPositions,
                'ball_position' => $this->ballPosition,
                'tactical_lines' => $this->tacticalLines,
            ]
        );
    }

    public function selectPlayer(int $playerId): void
    {
        $this->selectedPlayerId = $playerId;
    }

    public function updatedPlayerPhoto(PlayerCardImageService $imageService): void
    {
        $this->validate([
            'playerPhoto' => ['required', 'image', 'max:12288'],
        ]);

        $player = User::where('role', 'player')->with('playerProfile')->find($this->selectedPlayerId);
        if (! $player) {
            return;
        }

        $profile = $player->playerProfile ?? PlayerProfile::create([
            'user_id' => $player->id,
            'position' => 'Flank',
            'jersey_number' => 10,
            'team_name' => 'FUTSALIQ United',
        ]);

        if ($profile->avatar_path && Storage::disk('public')->exists($profile->avatar_path)) {
            Storage::disk('public')->delete($profile->avatar_path);
        }

        $path = $imageService->processAndStore($this->playerPhoto);
        $profile->update(['avatar_path' => $path]);
        $this->playerPhoto = null;

        session()->flash('status', "Foto {$player->name} berhasil diperbarui di Coach Board!");
    }

    public function updatePlayerPosition(int $playerId, float $x, float $y): void
    {
        $this->positions[$playerId] = [
            'x' => max(4, min(96, round($x, 1))),
            'y' => max(6, min(94, round($y, 1))),
        ];
        $this->persistBoard();
    }

    public function updateBallPosition(float $x, float $y): void
    {
        $this->ballPosition = [
            'x' => max(4, min(96, round($x, 1))),
            'y' => max(6, min(94, round($y, 1))),
        ];
        $this->persistBoard();
    }

    public function updateOpponentPosition(string $opponentKey, float $x, float $y): void
    {
        $this->opponentPositions[$opponentKey] = [
            'x' => max(4, min(96, round($x, 1))),
            'y' => max(6, min(94, round($y, 1))),
        ];
        $this->persistBoard();
    }

    public function addTacticalLine(string $type, float $x1, float $y1, float $x2, float $y2): void
    {
        if (! in_array($type, ['pass', 'move', 'shoot'], true)) {
            return;
        }

        $this->tacticalLines[] = [
            'type' => $type,
            'x1' => max(2, min(98, round($x1, 1))),
            'y1' => max(2, min(98, round($y1, 1))),
            'x2' => max(2, min(98, round($x2, 1))),
            'y2' => max(2, min(98, round($y2, 1))),
        ];
        $this->persistBoard();
    }

    public function undoTacticalLine(): void
    {
        array_pop($this->tacticalLines);
        $this->persistBoard();
    }

    public function clearTacticalLines(): void
    {
        $this->tacticalLines = [];
        $this->persistBoard();
    }

    public function applyFormation(string $formation): void
    {
        $this->activeFormation = $formation;
        $players = $this->coachPlayersQuery()->get();

        $coords = match ($formation) {
            '4-0' => [
                ['x' => 10, 'y' => 50],
                ['x' => 36, 'y' => 22],
                ['x' => 36, 'y' => 78],
                ['x' => 56, 'y' => 35],
                ['x' => 56, 'y' => 65],
            ],
            'power-play' => [
                ['x' => 34, 'y' => 50],
                ['x' => 58, 'y' => 18],
                ['x' => 58, 'y' => 82],
                ['x' => 80, 'y' => 32],
                ['x' => 80, 'y' => 68],
            ],
            default => [
                ['x' => 10, 'y' => 50],
                ['x' => 30, 'y' => 50],
                ['x' => 54, 'y' => 20],
                ['x' => 54, 'y' => 80],
                ['x' => 78, 'y' => 50],
            ],
        };

        foreach ($players as $index => $player) {
            $c = $coords[$index % count($coords)];
            $this->positions[$player->id] = ['x' => $c['x'], 'y' => $c['y']];
        }

        $this->opponentPositions = [
            'L1' => ['x' => 91, 'y' => 50],
            'L2' => ['x' => 76, 'y' => 30],
            'L3' => ['x' => 76, 'y' => 70],
            'L4' => ['x' => 64, 'y' => 50],
            'L5' => ['x' => 56, 'y' => 32],
        ];

        $this->ballPosition = ['x' => 50, 'y' => 50];
        $this->persistBoard();
    }

    public function render()
    {
        $players = $this->coachPlayersQuery()->get();

        $selectedPlayer = $players->firstWhere('id', $this->selectedPlayerId) ?? $players->first();
        if ($selectedPlayer && $this->selectedPlayerId !== $selectedPlayer->id) {
            $this->selectedPlayerId = $selectedPlayer->id;
        }

        $fallbackSlots = [
            ['x' => 10, 'y' => 50],
            ['x' => 30, 'y' => 50],
            ['x' => 54, 'y' => 20],
            ['x' => 54, 'y' => 80],
            ['x' => 78, 'y' => 50],
        ];

        $pitchPlayers = $players->values()->map(function ($player, $idx) use ($fallbackSlots) {
            $pos = $this->positions[$player->id] ?? $fallbackSlots[$idx % count($fallbackSlots)];

            return [
                'id' => $player->id,
                'name' => $player->name,
                'short_name' => explode(' ', $player->name)[0],
                'initials' => $player->initials(),
                'avatar_url' => $player->avatarUrl(),
                'position' => $player->playerProfile?->position ?? 'Flank',
                'jersey' => $player->playerProfile?->jersey_number ?? 10,
                'score' => $player->latestAssessment?->overall_score ?? 75,
                'x' => (float) ($pos['x'] ?? $pos[0] ?? 50),
                'y' => (float) ($pos['y'] ?? $pos[1] ?? 50),
            ];
        });

        $opponents = collect([
            ['key' => 'L1', 'label' => 'Kiper', 'number' => '1'],
            ['key' => 'L2', 'label' => 'Lawan 2', 'number' => '2'],
            ['key' => 'L3', 'label' => 'Lawan 3', 'number' => '3'],
            ['key' => 'L4', 'label' => 'Lawan 4', 'number' => '4'],
            ['key' => 'L5', 'label' => 'Lawan 5', 'number' => '5'],
        ])->map(function ($opp) {
            $pos = $this->opponentPositions[$opp['key']] ?? ['x' => 75, 'y' => 50];

            return array_merge($opp, [
                'x' => (float) ($pos['x'] ?? $pos[0] ?? 75),
                'y' => (float) ($pos['y'] ?? $pos[1] ?? 50),
            ]);
        });

        return view('livewire.coach.board', [
            'players' => $players,
            'selectedPlayer' => $selectedPlayer,
            'pitchPlayers' => $pitchPlayers,
            'opponents' => $opponents,
        ])->layoutData(['header' => 'Coach Board (5v5)']);
    }
}
