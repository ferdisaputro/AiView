<?php

namespace App\Livewire\Dashboard\Results;

use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    public $headers;
    public $rows;

    public function mount()
    {
        $this->headers = [
            ['key' => 'id_card', 'label' => 'ID Card'],
            ['key' => 'name', 'label' => 'Nama Lengkap'],
            ['key' => 'score', 'label' => 'Skor'],
            ['key' => 'status', 'label' => 'Status'],
        ];

        $this->rows = [
            ['id_card' => 'ID-2301', 'name' => 'Ayu Nisa', 'score' => 92, 'status' => 'Diterima'],
            ['id_card' => 'ID-2302', 'name' => 'Bagas Putra', 'score' => 78, 'status' => 'Ditolak'],
            ['id_card' => 'ID-2303', 'name' => 'Cindy Lestari', 'score' => 88, 'status' => 'Diterima'],
            ['id_card' => 'ID-2304', 'name' => 'Doni Pratama', 'score' => 65, 'status' => 'Ditolak'],
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.results.index');
    }
}
