<div class="flex flex-col gap-6">
    {{-- Bar Chart --}}
    <div class="bg-[#1e293b] p-4 rounded-2xl shadow-md text-gray-100">
        <h2 class="font-semibold text-lg">Poin Peserta</h2>
        <livewire:dashboard.results.components.chart-card 
            chartId="poinChart"
            chartType="bar"
            :chartData="[
                'labels' => ['Lorem 1', 'Lorem 2', 'Lorem 3', 'Lorem 4'],
                'datasets' => [[
                    'label' => 'Poin',
                    'data' => [90000, 60000, 50000, 75000],
                    'backgroundColor' => ['#06b6d4', '#ec4899', '#f97316', '#6366f1'],
                    'borderRadius' => 8,
                ]]
            ]"
            :chartOptions="[
                'responsive' => true,
                'plugins' => ['legend' => ['display' => true, 'labels' => ['color' => '#fff']]],
                'scales' => ['x' => ['ticks' => ['color' => '#fff']], 'y' => ['ticks' => ['color' => '#fff']]],
            ]"
        />
    </div>

    <div class="bg-[#1e293b] p-4 rounded-2xl shadow-md text-gray-100">
        <h2 class="font-semibold text-lg">Data Peserta</h2>
        <div class="flex gap-6">
            {{-- Doughnut Chart --}}
            <div class="flex-1">
                <livewire:dashboard.results.components.chart-card 
                    chartId="dataPesertaChart"
                    chartType="doughnut"
                    :chartData="[
                        'labels' => ['Diterima', 'Ditolak'],
                        'datasets' => [[
                            'data' => [3, 1],
                            'backgroundColor' => ['#22c55e', '#ef4444'],
                        ]]
                    ]"
                    :chartOptions="[
                        'plugins' => ['legend' => ['position' => 'right', 'labels' => ['color' => '#fff']]],
                    ]"
                />
            </div>
            <div class="col-span-2 flex-[1.5]">
                <x-table :headers="$headers" :rows="$rows" striped @row-click="alert($event.detail.name)" />
            </div>
        </div>
    </div>
</div>