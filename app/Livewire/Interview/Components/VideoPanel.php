<?php

namespace App\Livewire\Interview\Components;

use Livewire\Component;
use Mary\Traits\Toast;

class VideoPanel extends Component
{
    use Toast;

    public function showError($message) {
        $this->error($message);
    }

    public function render()
    {
        return view('livewire.interview.components.video-panel');
    }
}
