<div class="bg-gray-800 rounded-2xl flex items-center justify-center gap-6 py-4 shadow-lg relative">
    <div class="flex gap-3 items-center">
        <img src="/assets/brain.png" alt="ai.png" class="h-16 w-auto">
        <img src="/assets/voice.png" alt="voice.png" class="h-12 w-auto">
    </div>

    <div class="flex items-center gap-3 text-blue-400">
        <x-button 
            wire:click="toggleMic" 
            icon="o-microphone"
            class="w-12 h-12 {{ $micOn ? '' : 'bg-primary' }} bg-gray-700 rounded-full flex items-center justify-center" />

        <x-button 
            wire:click="toggleCam" 
            icon="o-video-camera"
            class="w-12 h-12 {{ $camOn ? '' : 'bg-primary' }} bg-gray-700 rounded-full flex items-center justify-center" />

        <x-button   
            wire:click="toggleCam" 
            icon="o-phone"
            class="w-12 h-12 bg-red-700 rounded-full flex items-center justify-center" />
    </div>


    <x-button icon="s-question-mark-circle" class="btn-circle absolute right-4 top-1/2 -translate-1/2" tooltip="help"/>
</div>
