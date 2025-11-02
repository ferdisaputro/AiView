<x-form wire:submit='signup'>
    <div class="flex flex-col items-center justify-center min-h-screen p-6">
        <h1 class="text-2xl font-bold mb-6">DAFTAR</h1>

        <div class="p-6 bg-gray-800 max-w-2xl w-full rounded-lg shadow-xl border border-gray-700/50">
            {{-- Profile Photo --}}
            <div class="flex flex-col items-center">
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" class="w-24 h-24 rounded-full object-cover mb-2 border border-base-100" />
                @else
                    <div class="avatar placeholder mb-2">
                        <div class="bg-neutral-focus text-neutral-content rounded-full w-24">
                            <span class="text-3xl">👤</span>
                        </div>
                    </div>
                @endif

                <x-file label="Foto Profil" wire:model="photo" accept="image/*" class="max-w-xs" />
            </div>

            {{-- Form Inputs --}}
            <div class="grid grid-cols-2 gap-4">
                <x-input label="Nama" placeholder="Nama Lengkap" wire:model.defer="name" />
                <x-input label="No. Telp" placeholder="08XXXXXXXXXX" wire:model.defer="phone_number" />
                <x-input label="NIK" placeholder="3515XXXXXXXXXX" wire:model.defer="nik" />
                <x-input label="Email" placeholder="example@gmail.com" wire:model.defer="email" type="email" />
                <x-input label="Password" type="password" placeholder="********" wire:model.defer="password" />
                <x-input label="Confirm Password" type="password" placeholder="********" wire:model.defer="password_confirmation" />
            </div>

            <div class="mt-4">
                <x-select label="Jenis Kelamin" wire:model="gender" :options="[['label' => 'Pria', 'value' => 'Pria'], ['label' => 'Wanita', 'value' => 'Wanita']]" option-value="value" option-label="label" />
            </div>

            <div class="mt-6 text-center">
                <x-button label="Daftar" class="btn-info w-full" type="submit" spinner="signup"/>
            </div>

            <p class="text-center text-sm mt-4">
                Sudah punya akun?
                <a href="{{ route('signin') }}" wire:navigate class="text-info hover:underline">Masuk disini</a>
            </p>
        </div>
    </div>
</x-form>