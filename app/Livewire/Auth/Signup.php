<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

#[Layout('components.layouts.interview')]
class Signup extends Component
{
    use WithFileUploads, Toast;

    public $photo;
    public $name;
    public $phone_number;
    public $nik;
    public $email;
    public $password;
    public $password_confirmation;
    public $gender = 'Pria';

    public function signup()
    {
        // Example validation
        $this->validate([
            'name' => 'required|string|min:3',
            'phone_number' => 'required|string',
            'nik' => 'required|string|unique:users',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|same:password_confirmation',
            'photo' => 'nullable|image|max:1024',
        ]);
        
        $profile_path = null;

        // 2. Proses Upload Foto (Jika Ada)
        if ($this->photo) {
            $profile_path = $this->photo->store('profile-photos', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'phone_number' => $this->phone_number,
            'nik' => $this->nik,
            'gender' => $this->gender,
            'profile_photo_path' => $profile_path,
        ]);

        $this->success('Registration successful! You can now log in.', redirectTo: route('signin'));
    }

    public function render()
    {
        return view('livewire.auth.signup');
    }
}
