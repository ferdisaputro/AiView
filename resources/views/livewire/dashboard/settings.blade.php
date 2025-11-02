<div class="min-h-screen bg-base-200 flex flex-col items-center py-6">
    <h2 class="text-2xl font-bold mb-6">INTERVIEW SETTING</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-[90%] md:w-[700px]">

        {{-- Left Panel - Question List --}}
        <div class="bg-white/20 rounded-2xl p-6 shadow-md">
            <div class="space-y-3 max-h-[350px] overflow-y-auto scrollbar-thin">
                @forelse ($questions as $index => $question)
                    <div class="flex items-center gap-2 bg-base-200 px-3 py-2 rounded-lg">
                        <input type="text" value="{{ $question }}" class="input input-sm flex-1 bg-transparent border-none focus:outline-none" readonly>
                        <button wire:click="removeQuestion({{ $index }})" class="text-error hover:scale-110 transition">
                            <x-icon name="o-trash" class="w-5 h-5" />
                        </button>
                    </div>
                @empty
                    <p class="text-center text-sm text-gray-400">Belum ada pertanyaan.</p>
                @endforelse
            </div>

            <button wire:click="generateQuestions" class="btn btn-info mt-4 w-full">Generate Pertanyaan</button>
        </div>

        {{-- Right Panel - Add Question --}}
        <div>
            <div class="bg-white/20 rounded-2xl p-6 shadow-md flex flex-col">
                <h3 class="text-center font-semibold mb-3">Buat Pertanyaan</h3>

                <textarea wire:model="newQuestion" class="textarea textarea-bordered w-full h-32 mb-3 resize-none" placeholder="Tuliskan Disini"></textarea>

                <button wire:click="addQuestion" class="btn btn-info w-full">Tambah Pertanyaan</button>
            </div>
        </div>
    </div>
</div>
