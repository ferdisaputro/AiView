<?php

namespace App\Livewire\Interview;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.interview')]
class Start extends Component
{
    public function render()
    {
        return view('livewire.interview.start');
    }
}
