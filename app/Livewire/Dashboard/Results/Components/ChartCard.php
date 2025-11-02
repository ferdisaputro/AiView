<?php

namespace App\Livewire\Dashboard\Results\Components;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class ChartCard extends Component
{
    public $title;
    public $chartId;
    public $chartType; // 'bar', 'doughnut', etc.
    public $chartData;
    public $chartOptions;

    public function mount($chartId, $chartType = 'bar', $chartData = [], $chartOptions = [])
    {
        $this->chartId = $chartId;
        $this->chartType = $chartType;
        $this->chartData = $chartData;
        $this->chartOptions = $chartOptions;
    }

    public function render()
    {
        return view('livewire.dashboard.results.components.chart-card');
    }
}
