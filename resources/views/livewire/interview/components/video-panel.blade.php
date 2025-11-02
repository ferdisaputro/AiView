<div class="bg-gray-800 p-4 rounded-2xl shadow-lg flex flex-col items-center justify-center h-full">
    <video id="camera" autoplay playsinline muted class="rounded-xl w-full h-72 object-cover bg-gray-700"></video>

    {{-- <img src="/assets/webcam.jpeg" alt="" class="rounded-xl w-full h-auto object-cover bg-gray-700"> --}}

    <div class="mt-3 text-gray-300 text-sm text-center">
        <p class="font-semibold">Preview {{ Auth::user()->name }}</p>
    </div>
</div>

@script
    <script>
        const video = document.getElementById('camera');
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            video.srcObject = stream;
        } catch (err) {
            console.log("error:" + err.message);

            $wire.showError("Gagal mengakses kamera dan mikrofon: " + err.message);
        }
    </script>
@endscript
