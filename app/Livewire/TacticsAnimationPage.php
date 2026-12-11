<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Animasi Skema 2D – FUTSALIQ')]
class TacticsAnimationPage extends Component
{
    public function render()
    {
        return view('livewire.tactics-animation-page')
            ->layoutData(['header' => 'Studio Video & Animasi Skema 2D']);
    }
}
