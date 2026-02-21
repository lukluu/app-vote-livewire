<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Auth;

new
    #[Layout('layouts.guest')]
    #[Title('Masuk')]
    class extends Component {

        public $email = '';
        public $password = '';
        public $remember = false;

        public function login()
        {
            $this->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
                session()->regenerate();

                // --- LOGIKA REDIRECT BERDASARKAN ROLE ---

                // 1. Jika Admin, paksa ke Dashboard
                if (Auth::user()->role === 'admin') {
                    return $this->redirect(route('admin.dashboard'), navigate: true);
                }

                // 2. Jika User Biasa, kembalikan ke halaman sebelumnya (atau Home)
                return $this->redirectIntended(route('home'), navigate: true);
            }

            $this->addError('email', 'Email atau password salah.');
        }
    }; ?>

<div class="p-6">
    <div class="text-center mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang</h2>
        <p class="text-gray-500 text-sm">Masuk untuk mulai voting karya.</p>
    </div>

    <form wire:submit="login">

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
            <input wire:model="email" type="email"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors
                @error('email') border-red-500 bg-red-50 @else border-gray-300 @enderror"
                placeholder="nama@email.com">
            @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
            <input wire:model="password" type="password"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors"
                placeholder="••••••••">
            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center text-sm text-gray-600 cursor-pointer">
                <input wire:model="remember" type="checkbox" class="form-checkbox text-blue-600 rounded">
                <span class="ml-2">Ingat saya</span>
            </label>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300 shadow-md">
            <span wire:loading.remove>Masuk Sekarang</span>
            <span wire:loading>Memproses...</span>
        </button>

    </form>

    <div class="mt-6 text-center border-t border-gray-100 pt-4">
        <p class="text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" wire:navigate class="text-blue-600 font-bold hover:underline">
                Daftar Disini
            </a>
        </p>
        <div class="mt-4">
            <a href="{{ route('home') }}" wire:navigate class="text-xs text-gray-400 hover:text-gray-600">← Kembali ke Galeri</a>
        </div>
    </div>
</div>