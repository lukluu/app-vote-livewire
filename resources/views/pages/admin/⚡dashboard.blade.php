<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\User;
use App\Models\Post;
use App\Models\Vote;

new
    #[Layout('layouts.admin')]
    #[Title('Dashboard Overview')]
    class extends Component {
        public function with(): array
        {
            return [
                'totalUsers' => User::count(),
                'totalPosts' => Post::count(),
                'pendingPosts' => Post::where('status', 'pending')->count(),
                'totalVotes' => Vote::count(),
            ];
        }
    }; ?>

<div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-bold uppercase">Total User</div>
            <div class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-bold uppercase">Total Karya</div>
            <div class="text-3xl font-bold text-blue-600 mt-2">{{ $totalPosts }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-bold uppercase">Menunggu Moderasi</div>
            <div class="text-3xl font-bold text-orange-500 mt-2">{{ $pendingPosts }}</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <div class="text-gray-500 text-sm font-bold uppercase">Total Suara Masuk</div>
            <div class="text-3xl font-bold text-green-600 mt-2">{{ $totalVotes }}</div>
        </div>

    </div>

    <div class="bg-white p-8 rounded-lg shadow-sm border border-gray-200 text-center">
        <h3 class="text-xl font-bold text-gray-800">Selamat Datang di Panel Admin</h3>
        <p class="text-gray-500 mt-2">Gunakan menu di sebelah kiri untuk mengelola konten website.</p>
    </div>
</div>