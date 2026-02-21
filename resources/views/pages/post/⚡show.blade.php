<?php

use App\Models\Post;
use App\Models\Vote;
use App\Models\Comment;
use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

new
    #[Layout('layouts.app')]
    #[Title('Detail Karya')]
    class extends Component {

        public \App\Models\Category $category;
        public \App\Models\Post $post;

        public $commentBody = '';

        public function toggleVote()
        {
            if (!Auth::check()) return $this->redirect(route('login'), navigate: true);

            $userId = Auth::id();
            $vote = Vote::where('user_id', $userId)->where('post_id', $this->post->id)->first();

            if ($vote) {
                $vote->delete();
            } else {
                Vote::create(['user_id' => $userId, 'post_id' => $this->post->id]);
            }

            $this->post->refresh();
        }

        public function addComment()
        {
            if (!Auth::check()) return $this->redirect(route('login'), navigate: true);

            $this->validate(['commentBody' => 'required|min:3']);

            Comment::create([
                'user_id' => Auth::id(),
                'post_id' => $this->post->id,
                'body' => $this->commentBody
            ]);

            $this->commentBody = '';
            $this->post->refresh();
        }

        // --- FUNGSI HAPUS (BARU) ---
        public function deletePost()
        {
            // 1. Cek Login
            if (!Auth::check()) return;

            // 2. Cek Kepemilikan (Security)
            if (Auth::id() !== $this->post->user_id) {
                abort(403, 'Unauthorized');
            }

            // 3. Hapus Data
            $this->post->delete();

            // 4. Redirect ke Home
            session()->flash('message', 'Postingan berhasil dihapus.');
            return $this->redirect(route('profile'), navigate: true);
        }
    }; ?>

<div class="bg-white min-h-screen pb-20">

    <div class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200 px-4 py-3 flex justify-between items-center shadow-sm">

        <div class="flex items-center space-x-3">
            <a href="{{ route('home') }}" wire:navigate class="p-1 -ml-1 rounded-full hover:bg-gray-100 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h1 class="font-bold text-lg text-gray-800 line-clamp-1">Detail Karya</h1>
        </div>

        @if(Auth::id() === $post->user_id)
        <div class="flex items-center space-x-1">

            <a href="{{ route('post.edit', $post) }}" wire:navigate class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-full transition" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
            </a>

            <button wire:click="deletePost"
                wire:confirm="Apakah Anda yakin ingin menghapus karya ini? Tindakan ini tidak dapat dibatalkan."
                class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-full transition"
                title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>

        </div>
        @endif

    </div>

    <div class="w-full bg-black">
        @if($this->post->type == 'image')
        <img src="{{ asset($this->post->file_path) }}" class="w-full h-auto max-h-[80vh] object-contain mx-auto" alt="Detail">
        @else
        <video controls autoplay class="w-full h-auto max-h-[80vh] mx-auto">
            <source src="{{ asset($this->post->file_path) }}" type="video/mp4">
        </video>
        @endif
    </div>

    <div class="p-5">
        <div class="flex justify-between items-center mb-2">
            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">{{ $post->category->name }}</span>
            <span class="text-gray-400 text-xs">{{ $post->created_at->format('d M Y, H:i') }}</span>
        </div>

        <h2 class="text-xl font-bold text-gray-900 leading-tight mb-2">{{ $post->title }}</h2> @if($post->caption)
        <p class="text-gray-700 text-sm mb-3 leading-relaxed">{{ $post->caption }}</p>
        @endif

        <p class="text-gray-500 text-xs mb-6">Karya oleh: <span class="font-bold text-gray-900">{{ $post->user->name }}</span></p>

        <div class="flex items-center space-x-4 mb-8">
            <button wire:click="toggleVote"
                class="flex-1 py-3 rounded-xl font-bold text-lg flex items-center justify-center space-x-2 transition-all active:scale-95 shadow-md
                {{ $post->is_voted ? 'bg-green-600 text-white shadow-green-200' : 'bg-gray-900 text-white shadow-gray-400' }}">
                @if($post->is_voted)
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Sudah Dipilih</span>
                @else
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                </svg>
                <span>Vote Karya Ini</span>
                @endif
            </button>
            <div class="text-center">
                <div class="text-2xl font-black text-gray-800">{{ $post->votes()->count() }}</div>
                <div class="text-[10px] text-gray-500 uppercase font-bold">Suara</div>
            </div>
        </div>

        <hr class="border-gray-100 mb-6">

        <h3 class="font-bold text-gray-800 mb-4 text-lg">Komentar ({{ $post->comments()->count() }})</h3>

        @auth
        <form wire:submit="addComment" class="mb-6 flex gap-2">
            <input wire:model="commentBody" type="text" placeholder="Tulis komentar..." class="flex-1 bg-gray-50 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold text-sm hover:bg-blue-700">Kirim</button>
        </form>
        @else
        <div class="bg-gray-50 p-4 rounded-lg text-center mb-6">
            <p class="text-sm text-gray-500 mb-2">Login untuk ikut berkomentar</p>
            <a href="{{ route('login') }}" wire:navigate class="text-blue-600 font-bold text-sm underline">Login Sekarang</a>
        </div>
        @endauth

        <div class="space-y-4">
            @foreach($post->comments()->latest()->get() as $comment)
            <div class="flex space-x-3">
                <div class="w-8 h-8 rounded-full bg-gray-200 flex-shrink-0 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name={{ $comment->user->name }}&background=random" alt="av">
                </div>
                <div class="bg-gray-50 p-3 rounded-lg rounded-tl-none flex-1">
                    <div class="flex justify-between items-start">
                        <span class="font-bold text-sm text-gray-900">{{ $comment->user->name }}</span>
                        <span class="text-[10px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-700 text-sm mt-1">{{ $comment->body }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>