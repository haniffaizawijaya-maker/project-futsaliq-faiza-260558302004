<?php

namespace App\Livewire;

use App\Models\TacticalPlay;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Tactical Playbook – FUTSALIQ')]
class TacticalPlaybookPage extends Component
{
    public string $search = '';

    public string $category = '';

    public string $difficulty = '';

    public string $position = '';

    public string $objective = '';

    public function mount(): void
    {
        $this->search = (string) request()->query('search', '');
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'difficulty', 'position', 'objective']);
    }

    public function render()
    {
        $plays = TacticalPlay::query()
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->category, fn ($q) => $q->where('category', $this->category))
            ->when($this->difficulty, fn ($q) => $q->where('difficulty', $this->difficulty))
            ->when($this->position, fn ($q) => $q->where('target_position', $this->position))
            ->when($this->objective, fn ($q) => $q->where('objective', 'like', "%{$this->objective}%"))
            ->orderBy('id')
            ->get();

        $categories = [
            'Attacking Formation',
            'Attacking Patterns',
            'Defensive Systems',
            'Transition Play',
            'Set-Piece',
            'Advanced Tactics',
        ];

        return view('livewire.tactical-playbook-page', [
            'plays' => $plays,
            'categories' => $categories,
            'totalCount' => TacticalPlay::count(),
        ])->layoutData(['header' => 'FUTSALIQ Tactical Playbook (5v5)']);
    }
}
