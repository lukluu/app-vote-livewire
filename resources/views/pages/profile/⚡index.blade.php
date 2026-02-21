<?php

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

new
    #[Layout('layouts.app')]
    #[Title('Profil Saya')]
    class extends Component {

        public function with(): array
        {
            return [
                'user' => Auth::user(),
                'posts' => Post::where('user_id', Auth::id())
                    ->withCount('votes')
                    ->latest()
                    ->get()
            ];
        }

        public function logout()
        {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            return $this->redirect('/', navigate: true);
        }

        // --- FUNGSI HAPUS POST ---
        public function deletePost($postId)
        {
            $post = Post::find($postId);

            // Pastikan yang menghapus adalah pemiliknya
            if ($post && $post->user_id === Auth::id()) {
                // Hapus file fisik (Opsional, tapi disarankan agar storage tidak penuh)
                Storage::disk('public')->delete(str_replace('storage/', '', $post->file_path));

                $post->delete();
                $this->dispatch('post-deleted'); // Refresh UI jika perlu
            }
        }
    }; ?>

<div class="bg-white min-h-screen pb-24">

    <div class="bg-white px-4 pt-8 pb-4 text-center border-b border-gray-100">
        <div class="relative w-24 h-24 mx-auto mb-3">
            <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-3xl font-bold border-4 border-white shadow-md overflow-hidden">
                {{ substr($user->name, 0, 1) }}
            </div>
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
        <p class="text-sm text-gray-500 mb-4">{{ '@' . $user->username }}</p>

        <div class="flex justify-center gap-6 mb-6">
            <div class="text-center">
                <span class="block font-bold text-lg text-gray-800">{{ $posts->count() }}</span>
                <span class="text-xs text-gray-500">Karya</span>
            </div>
            <div class="text-center">
                <span class="block font-bold text-lg text-gray-800">
                    {{ $user->posts()->withCount('votes')->get()->sum('votes_count') }}
                </span>
                <span class="text-xs text-gray-500">Total Suara</span>
            </div>
        </div>

        <button wire:click="logout" wire:confirm="Yakin ingin keluar?" class="w-full py-2 border border-red-200 text-red-600 font-semibold rounded-lg text-sm hover:bg-red-50 transition">
            Keluar Akun
        </button>
    </div>

    <div class="p-1">
        <h3 class="px-3 py-2 text-sm font-bold text-gray-400 uppercase tracking-wider">Karya Saya</h3>

        @if($posts->count() > 0)
        <div class="grid grid-cols-2 gap-2 px-2"> @foreach($posts as $post)
            <div class="relative bg-gray-100 rounded-lg overflow-hidden group border border-gray-200 shadow-sm" wire:key="post-{{ $post->id }}">

                <a href="{{ route('post.show', ['category' => $post->category, 'post' => $post]) }}" wire:navigate class="block aspect-square">
                    @if($post->type == 'image')
                    <img src="{{ asset($post->file_path) }}" class="w-full h-full object-cover" alt="Post">
                    @else
                    <video src="{{ asset($post->file_path) }}" class="w-full h-full object-cover"></video>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <svg class="w-8 h-8 text-white drop-shadow-md" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </div>
                    @endif
                </a>

                <div class="absolute top-2 right-2 flex space-x-1">

                    <a href="{{ route('post.edit', $post) }}" wire:navigate class="bg-white/90 p-1.5 rounded-md text-gray-600 hover:text-blue-600 shadow-sm backdrop-blur-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                    </a>

                    <button wire:click="deletePost({{ $post->id }})"
                        wire:confirm="Yakin ingin menghapus karya ini? Tindakan ini tidak bisa dibatalkan."
                        class="bg-white/90 p-1.5 rounded-md text-gray-600 hover:text-red-600 shadow-sm backdrop-blur-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>

                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/70 to-transparent p-2 pt-6">
                    <p class="text-white text-xs font-bold truncate">{{ $post->title }}</p>
                    <p class="text-gray-300 text-[10px]">{{ $post->votes_count }} Suara</p>
                </div>

            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <p class="text-sm">Belum ada karya yang diupload.</p>
            <a href="{{ route('post.create') }}" class="text-blue-600 text-sm font-bold mt-2 inline-block">Upload Sekarang</a>
        </div>
        @endif
    </div>

</div>