<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.interview')]
class Signin extends Component
{
    // Properti yang akan diikat (bind) ke input form
    public string $email = '';
    public string $password = '';

    // Aturan validasi
    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    // Metode yang dipanggil saat tombol "Masuk" diklik
    public function login()
    {
        // Jalankan validasi
        $this->validate();

        // Coba otentikasi
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();

            // Redirect pengguna ke halaman utama atau dashboard
            return redirect()->intended('/');
        }

        // Jika otentikasi gagal, tampilkan pesan error
        $this->addError('email', 'Email atau password yang Anda masukkan salah.');
    }

    public function render()
    {
        return view('livewire.auth.signin');
    }
}
