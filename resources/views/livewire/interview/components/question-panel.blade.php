<div class="bg-gray-800 p-5 rounded-2xl shadow-lg flex flex-col justify-between h-full">
    <div class="h-full">
        <div class="text-sm text-gray-400">Pertanyaan {{ $currentQuestion }} dari {{ $totalQuestions }}</div>
        <div class="flex gap-6 justify-between h-full">
            <div class="flex flex-col h-full py-8">
                <h2 class="text-3xl font-bold mt-2">
                    {{ $question[1] }}
                </h2>
            </div>
            <div class="relative">
                <div class="w-12 h-12 rounded-full border-2 border-blue-400 flex items-center justify-center text-lg font-semibold">
                    0:{{ str_pad($time, 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
    </div>
</div>


@script
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('start-timer', () => {
                let time = 23;
                setInterval(() => {
                    if (time > 0) {
                        time--;
                        Livewire.find(document.querySelector('[wire\\:id]').getAttribute('wire:id')).set('time', time);
                    }
                }, 1000);
            });
        });
    </script>
@endscript
