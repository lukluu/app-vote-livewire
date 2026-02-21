<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

new
    #[Layout('layouts.guest')]
    #[Title('Daftar Akun')]
    class extends Component {

        public $name = '';
        public $username = ''; // Tambahan username agar unik
        public $email = '';
        public $password = '';
        public $password_confirmation = '';

        public function register()
        {
            $validated = $this->validate([
                'name' => 'required|min:3',
                'username' => 'required|min:3|unique:users,username',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed', // confirmed ngecek password_confirmation otomatis
            ]);

            $user = User::create([
                'name' => $this->name,
                'username' => strtolower(str_replace(' ', '', $this->username)), // Sanitasi username simpel
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'role' => 'user' // Default role
            ]);

            Auth::login($user);

            return $this->redirect(route('home'), navigate: true);
        }
    }; ?>

<div class="p-6">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
        <p class="text-gray-500 text-sm">Bergabung untuk ikut voting.</p>
    </div>

    <form wire:submit="register">

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Nama Lengkap</label>
            <input wire:model="name" type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Username (Tanpa spasi)</label>
            <input wire:model="username" type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            @error('username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Email</label>
            <input wire:model="email" type="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block text-gray-700 text-sm font-bold mb-1">Password</label>
            <input wire:model="password" type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-1">Ulangi Password</label>
            <input wire:model="password_confirmation" type="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <button type="submit"
            class="w-full bg-green-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-green-700 transition duration-300 shadow-md">
            <span wire:loading.remove>Daftar Akun</span>
            <span wire:loading>Menyimpan...</span>
        </button>

    </form>

    <div class="mt-6 text-center border-t border-gray-100 pt-4">
        <p class="text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" wire:navigate class="text-blue-600 font-bold hover:underline">
                Masuk Disini
            </a>
        </p>
    </div>
</div>