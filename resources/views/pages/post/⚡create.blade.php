<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Str; // Penting untuk buat slug
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\Category;

new
    #[Layout('layouts.app')]
    #[Title('Upload Karya')]
    class extends Component {
        use WithFileUploads;

        // --- PROPERTY FORM ---
        public $title = '';         // Baru (Sesuai migrasi)
        public $caption = '';       // Deskripsi
        public $category_id = '';
        public $mediaType = 'image';

        // --- PROPERTY FILE ---
        public $photo;
        public $video;

        // --- RULES VALIDASI ---
        protected function rules()
        {
            $mediaRule = $this->mediaType == 'image'
                ? ['photo' => 'required|image|max:5120'] // Max 5MB
                : ['video' => 'required|mimetypes:video/mp4,video/quicktime|max:20480']; // Max 20MB

            return array_merge($mediaRule, [
                'title'       => 'required|min:3|max:255', // Judul wajib
                'caption'     => 'nullable|max:1000',      // Caption boleh kosong
                'category_id' => 'required|exists:categories,id',
            ]);
        }

        // Validasi Realtime saat file dipilih
        public function updatedPhoto()
        {
            $this->validateOnly('photo');
        }
        public function updatedVideo()
        {
            $this->validateOnly('video');
        }

        public function save()
        {
            $this->validate();

            // 1. GENERATE SLUG (Dari Title)
            // Contoh: "Foto Kucing" -> "foto-kucing-ax9z2"
            $slug = Str::slug($this->title) . '-' . Str::random(5);

            // 2. PROSES UPLOAD
            $path = '';
            if ($this->mediaType == 'image') {
                $path = $this->photo->store('posts/images', 'public');
            } else {
                $path = $this->video->store('posts/videos', 'public');
            }

            // 3. SIMPAN KE DATABASE
            Post::create([
                'user_id'     => Auth::id(),
                'category_id' => $this->category_id,
                'title'       => $this->title,      // Sesuai migrasi
                'slug'        => $slug,             // Sesuai migrasi
                'caption'     => $this->caption,    // Sesuai migrasi
                'type'        => $this->mediaType,
                'file_path'   => 'storage/' . $path,
                'status'      => 'active'
            ]);

            // 4. RESET & REDIRECT
            session()->flash('message', 'Karya berhasil diupload!');
            return $this->redirect(route('home'), navigate: true);
        }
    }; ?>

<div class="bg-gray-50 min-h-screen pb-24">

    <div class="bg-white px-4 py-3 border-b border-gray-200 sticky top-0 z-50 flex items-center justify-between shadow-sm">
        <a href="{{ route('home') }}" wire:navigate class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>
        <h1 class="font-bold text-lg text-gray-800">Upload Karya</h1>
        <div class="w-6"></div>
    </div>

    <form wire:submit="save" class="p-4 space-y-5">

        <div class="flex p-1 bg-gray-200 rounded-lg">
            <button type="button" wire:click="$set('mediaType', 'image')"
                class="flex-1 py-2 text-sm font-bold rounded-md transition-all {{ $mediaType == 'image' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                Foto 📷
            </button>
            <button type="button" wire:click="$set('mediaType', 'video')"
                class="flex-1 py-2 text-sm font-bold rounded-md transition-all {{ $mediaType == 'video' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                Video 🎥
            </button>
        </div>

        <div class="w-full">
            @if($mediaType == 'image')
            <div class="relative group">
                @if ($photo)
                <img src="{{ $photo->temporaryUrl() }}" class="w-full h-64 object-contain bg-black rounded-xl border border-gray-300">
                <label for="photoInput" class="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-3 py-1.5 rounded-full cursor-pointer hover:bg-black transition">Ganti Foto</label>
                @else
                <label for="photoInput" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-white hover:bg-gray-50 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mb-1 text-sm text-gray-500"><span class="font-bold">Klik upload</span> foto</p>
                        <p class="text-xs text-gray-400">JPG, PNG (Max 5MB)</p>
                    </div>
                </label>
                @endif
                <input type="file" id="photoInput" wire:model="photo" accept="image/*" class="hidden">
            </div>
            @error('photo') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror

            @else
            <div class="relative group">
                @if ($video)
                <video controls class="w-full h-64 bg-black rounded-xl border border-gray-300">
                    <source src="{{ $video->temporaryUrl() }}" type="video/mp4">
                </video>
                <label for="videoInput" class="absolute bottom-3 right-3 bg-black/70 text-white text-xs px-3 py-1.5 rounded-full cursor-pointer hover:bg-black transition">Ganti Video</label>
                @else
                <label for="videoInput" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-white hover:bg-gray-50 transition">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-10 h-10 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                        <p class="mb-1 text-sm text-gray-500"><span class="font-bold">Klik upload</span> video</p>
                        <p class="text-xs text-gray-400">MP4 (Max 20MB)</p>
                    </div>
                </label>
                @endif
                <input type="file" id="videoInput" wire:model="video" accept="video/mp4,video/quicktime" class="hidden">
            </div>
            @error('video') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            @endif

            <div wire:loading wire:target="photo, video" class="w-full mt-2">
                <div class="bg-blue-50 text-blue-600 text-xs font-bold px-3 py-2 rounded-lg flex items-center animate-pulse">
                    <svg class="animate-spin h-4 w-4 mr-2" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Sedang memproses file...
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 space-y-4">

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul Karya</label>
                <input type="text" wire:model="title" placeholder="Berikan judul yang menarik..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm font-semibold text-gray-800 placeholder-gray-400">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori</label>
                <div class="relative">
                    <select wire:model="category_id" class="w-full appearance-none px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
                        <option value="">Pilih Kategori</option>
                        @foreach(Category::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Deskripsi (Opsional)</label>
                <textarea wire:model="caption" rows="3" placeholder="Ceritakan detail tentang karyamu..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm"></textarea>
                @error('caption') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

        </div>

        <div class="pt-2 pb-10">
            <button type="submit"
                wire:loading.attr="disabled"
                class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl shadow-lg hover:bg-blue-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed flex justify-center items-center">

                <span wire:loading.remove>Posting Karya</span>

                <span wire:loading class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Menyimpan...
                </span>
            </button>
        </div>

    </form>
</div>