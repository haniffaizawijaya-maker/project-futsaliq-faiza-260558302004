<?php

namespace App\Livewire;

use App\Models\TrainingProgram;
use App\Models\TrainingSchedule;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Jadwal & Program Latihan – FUTSALIQ')]
class TrainingPage extends Component
{
    public string $search = '';

    public string $categoryFilter = '';

    public bool $showScheduleModal = false;

    public string $title = '';

    public string $scheduled_at = '';

    public string $location = 'GOR Futsal Arena Utama';

    public string $target_position = 'Semua Posisi';

    public ?int $training_program_id = null;

    public function mount(): void
    {
        $this->scheduled_at = now()->addDays(2)->format('Y-m-d\TH:i');
    }

    public function createSchedule(): void
    {
        $user = Auth::user();
        if (! $user->isCoach() && ! $user->isAdmin()) {
            abort(403);
        }

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'target_position' => ['required', 'string', 'max:100'],
            'training_program_id' => ['nullable', 'exists:training_programs,id'],
        ]);

        TrainingSchedule::create([
            'coach_id' => $user->id,
            'training_program_id' => $validated['training_program_id'] ?: null,
            'title' => $validated['title'],
            'scheduled_at' => $validated['scheduled_at'],
            'location' => $validated['location'],
            'target_position' => $validated['target_position'],
            'status' => 'upcoming',
        ]);

        $this->reset(['title', 'showScheduleModal']);
        session()->flash('status', 'Jadwal latihan baru berhasil ditambahkan.');
    }

    public function deleteSchedule(int $id): void
    {
        $user = Auth::user();
        if (! $user->isCoach() && ! $user->isAdmin()) {
            abort(403);
        }

        TrainingSchedule::findOrFail($id)->delete();
        session()->flash('status', 'Jadwal latihan dihapus.');
    }

    public function render()
    {
        $programs = TrainingProgram::when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->get();

        $schedules = TrainingSchedule::with('program')
            ->orderBy('scheduled_at')
            ->get();

        $canManage = Auth::user()->isCoach() || Auth::user()->isAdmin();

        return view('livewire.training-page', [
            'programs' => $programs,
            'schedules' => $schedules,
            'canManage' => $canManage,
        ])->layoutData(['header' => 'Jadwal & Program Latihan']);
    }
}
