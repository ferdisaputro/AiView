<div class="flex items-center justify-center min-h-screen bg-gray-900">
    <div class="w-full max-w-sm p-6 bg-gray-800 rounded-lg shadow-xl border border-gray-700/50">

        <h1 class="text-3xl font-bold text-center text-white mb-8">MASUK</h1>

        {{-- Gunakan x-form untuk Livewire --}}
        <x-form wire:submit="login" class="space-y-6">

            <x-input
                label="Email"
                wire:model="email"
                placeholder="email@gmail.com"
                icon="o-envelope"
                type="email"
                class="bg-gray-700/50 text-white border-gray-600 focus:ring-emerald-500 focus:border-emerald-500"
                hint-class="text-gray-400"
            />

            <x-input
                label="Password"
                wire:model="password"
                placeholder="********"
                icon="o-lock-closed"
                type="password"
                class="bg-gray-700/50 text-white border-gray-600 focus:ring-emerald-500 focus:border-emerald-500"
                hint-class="text-gray-400"
            />

            {{-- <div class="flex justify-end text-sm">
                <a href="#" class="text-blue-400 hover:text-blue-300">
                    Lupa Password?
                </a>
            </div> --}}

            {{-- Gunakan x-button dengan style warna custom --}}
            <x-button
                class="w-full mt-6 bg-emerald-700 text-white hover:bg-emerald-600 border border-emerald-600"
                type="submit"
                spinner="login"
            >
                Masuk
            </x-button>

            <div class="text-center text-sm text-gray-400">
                Belum punya akun?
                <a href="{{ route('signup') }}" wire:navigate class="text-blue-400 hover:text-blue-300 ml-1">
                    Daftar disini
                </a>
            </div>
        </x-form>
    </div>
</div>