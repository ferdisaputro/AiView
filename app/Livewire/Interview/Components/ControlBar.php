<?php

namespace App\Livewire\Interview\Components;

use Livewire\Component;

class ControlBar extends Component
{
    public $micOn = true;
    public $camOn = true;

    public function toggleMic() { $this->micOn = !$this->micOn; }
    public function toggleCam() { $this->camOn = !$this->camOn; }

    public function render()
    {
        return view('livewire.interview.components.control-bar');
    }
}
