<div class="bg-[#0f172a] p-3 rounded-xl">
    <canvas id="{{ $chartId }}" height="120"></canvas>
</div>
@script
    <script>
        const ctx = document.getElementById('{{ $chartId }}').getContext('2d');
        new Chart(ctx, {
            type: '{{ $chartType }}',
            data: @json($chartData),
            options: @json($chartOptions),
        });
    </script>
@endscript