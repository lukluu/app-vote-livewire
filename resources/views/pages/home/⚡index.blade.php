<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use App\Models\Post;
use App\Models\Vote;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

new
    #[Layout('layouts.app')]
    #[Title('Galeri Voting')]
    class extends Component {
        use WithPagination;

        protected $paginationTheme = 'tailwind';

        // --- FILTER STATES ---
        #[Url(history: true)]
        public $search = '';

        #[Url(history: true)]
        public $category = '';

        #[Url(history: true)]
        public $sort = 'latest';

        public function updatedSearch()
        {
            $this->resetPage();
        }
        public function updatedCategory()
        {
            $this->resetPage();
        }
        public function updatedSort()
        {
            $this->resetPage();
        }

        public function with(): array
        {
            // 1. QUERY UTAMA
            $query = Post::with(['user', 'category'])
                ->withCount(['votes', 'comments'])
                ->where('status', 'active'); // <--- FILTER PENTING: HANYA TAMPILKAN YG AKTIF

            // 2. SEARCH
            if ($this->search) {
                $query->where('caption', 'like', '%' . $this->search . '%') // Cari di caption
                    ->orWhere('title', 'like', '%' . $this->search . '%'); // Cari di judul juga (opsional)
            }

            // 3. KATEGORI
            if ($this->category) {
                $query->where('category_id', $this->category);
            }

            // 4. SORTING
            switch ($this->sort) {
                case 'popular':
                    $query->orderBy('votes_count', 'desc');
                    break;
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            return [
                'posts' => $query->simplePaginate(10),
                'categories' => Category::all(),
            ];
        }

        // --- LOGIKA VOTE ---
        public function toggleVote($postId)
        {
            if (!Auth::check()) {
                return $this->redirect(route('login'), navigate: true);
            }

            $userId = Auth::id();
            $existingVote = Vote::where('user_id', $userId)->where('post_id', $postId)->first();

            if ($existingVote) {
                $existingVote->delete();
            } else {
                Vote::create(['user_id' => $userId, 'post_id' => $postId]);
            }
        }

        // --- LOGIKA LOGOUT ---
        public function logout()
        {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            return $this->redirect('/', navigate: true);
        }
    }; ?>

<div class="bg-gray-100 min-h-screen pb-10">

    <div class="bg-white shadow-md sticky top-0 z-50 border-b border-gray-200">

        <div class="px-4 py-3 flex justify-between items-center border-b border-gray-100">
            <h1 class="text-lg font-bold text-gray-800 uppercase tracking-wide">Galeri Voting</h1>

            @auth
            <div class="flex items-center gap-3">
                <div class="flex items-center space-x-2">
                    <div class="text-right hidden sm:block">
                        <span class="block text-xs font-bold text-gray-800">{{ auth()->user()->username }}</span>
                    </div>
                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xs border border-blue-200">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                </div>

                <div class="h-6 w-px bg-gray-200"></div>

                <button wire:click="logout"
                    wire:confirm="Apakah Anda yakin ingin keluar?"
                    class="text-gray-400 hover:text-red-500 transition-colors p-1"
                    title="Keluar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </div>
            @else
            <a href="{{ route('login') }}" wire:navigate class="text-sm font-bold text-blue-600 border border-blue-600 px-4 py-1.5 rounded hover:bg-blue-50 transition">
                Masuk
            </a>
            @endauth
        </div>

        <div class="px-4 py-3 space-y-3 bg-white/50 backdrop-blur-sm">
            <div class="relative">
                <input wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Cari judul postingan..."
                    class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="flex gap-2">
                <div class="relative w-1/2">
                    <select wire:model.live="sort" class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-2 px-3 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500 text-xs font-medium transition-all">
                        <option value="latest">📅 Terbaru</option>
                        <option value="popular">🔥 Terpopuler</option>
                        <option value="oldest">⏳ Terlama</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>

                <div class="relative w-1/2">
                    <select wire:model.live="category" class="w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-2 px-3 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500 text-xs font-medium transition-all">
                        <option value="">📂 Semua Kategori</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 space-y-6">
        @forelse($posts as $post)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition hover:shadow-md" wire:key="post-{{ $post->id }}">

            <a href="{{ route('post.show', ['category' => $post->category, 'post' => $post]) }}" wire:navigate class="block w-full bg-black relative group cursor-pointer">
                @if($post->type == 'image')
                <img loading="lazy" src="{{ asset($post->file_path) }}" class="w-full h-auto object-cover" alt="Karya">
                @else
                <video preload="metadata" poster="{{ $post->thumbnail_path }}" class="w-full h-auto">
                    <source src="{{ asset($post->file_path) }}" type="video/mp4">
                </video>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="bg-black/40 rounded-full p-3 backdrop-blur-sm">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </div>
                </div>
                @endif

                <span class="absolute top-2 left-2 bg-black/60 backdrop-blur-sm text-white text-[10px] px-2 py-1 rounded font-medium border border-white/20 shadow-sm">
                    {{ $post->category->name }}
                </span>
            </a>

            <div class="p-4">
                <a href="{{ route('post.show', ['category' => $post->category, 'post' => $post]) }}" wire:navigate class="block hover:text-blue-600 transition">
                    <p class="text-gray-900 font-bold text-lg leading-tight mb-1">{{ $post->caption }}</p>
                </a>

                <div class="flex justify-between items-center text-xs text-gray-500 mb-3">
                    <span>Oleh: <span class="text-gray-800 font-semibold">{{ $post->user->name }}</span></span>
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                </div>

                <hr class="border-gray-100 mb-3">

                <div class="flex justify-between items-center gap-3">
                    <button wire:click="toggleVote({{ $post->id }})"
                        wire:loading.attr="disabled"
                        class="flex-1 flex items-center justify-center space-x-2 py-2.5 rounded-lg font-bold transition-all duration-200 border shadow-sm active:scale-95
                        {{ $post->is_voted 
                            ? 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100' 
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' 
                        }}">

                        @if($post->is_voted)
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Sudah Dipilih</span>
                        @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                        </svg>
                        <span>Vote Karya</span>
                        @endif
                    </button>

                    <div class="flex flex-col items-center justify-center min-w-[60px] bg-gray-50 rounded-lg py-1 border border-gray-100">
                        <span class="text-lg font-extrabold text-gray-800 leading-none">{{ $post->votes_count }}</span>
                        <span class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Suara</span>
                    </div>
                </div>

                <div class="mt-3 text-center">
                    <a href="{{ route('post.show', ['category' => $post->category, 'post' => $post]) }}" wire:navigate class="text-xs font-semibold text-gray-400 hover:text-blue-600 transition">
                        Lihat Detail & {{ $post->comments_count }} Komentar →
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <div class="bg-gray-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 border border-gray-200">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-gray-900 font-bold text-lg">Tidak ada postingan</h3>
            <p class="text-gray-500 text-sm mt-1">Belum ada karya yang disetujui atau sesuai pencarian Anda.</p>
            <button wire:click="$set('search', '')" class="text-blue-600 text-sm font-bold mt-4 hover:underline">
                Reset Pencarian
            </button>
        </div>
        @endforelse
    </div>

    <div class="px-4 py-6">
        {{ $posts->links() }}
    </div>

</div>