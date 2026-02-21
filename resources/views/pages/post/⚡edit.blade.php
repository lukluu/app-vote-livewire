<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Models\Category;

new
    #[Layout('layouts.app')]
    #[Title('Edit Karya')]
    class extends Component {
        use WithFileUploads;
        public \App\Models\Category $category;
        public Post $post;

        // Data Form
        public $title = '';
        public $caption = '';
        public $category_id = '';
        public $mediaType = 'image'; // Tipe media yang SEDANG dipilih user (bisa beda dengan data lama)

        // File Baru (Opsional)
        public $newPhoto;
        public $newVideo;

        public function mount(Post $post)
        {
            // 1. CEK PEMILIK (Security)
            if (Auth::id() !== $post->user_id) {
                abort(403, 'Anda tidak memiliki izin mengedit karya ini.');
            }

            // 2. ISI DATA LAMA
            $this->post = $post;
            $this->title = $post->title;
            $this->caption = $post->caption;
            $this->category_id = $post->category_id;
            $this->mediaType = $post->type; // Set tab sesuai tipe file lama
        }

        protected function rules()
        {
            // Validasi file hanya jika user mengupload file baru
            $mediaRule = [];
            if ($this->newPhoto) {
                $mediaRule['newPhoto'] = 'image|max:5120'; // Max 5MB
            }
            if ($this->newVideo) {
                $mediaRule['newVideo'] = 'mimetypes:video/mp4,video/quicktime|max:20480'; // Max 20MB
            }

            return array_merge($mediaRule, [
                'title'       => 'required|min:3|max:255',
                'caption'     => 'nullable|max:1000',
                'category_id' => 'required|exists:categories,id',
            ]);
        }

        // Validasi Realtime
        public function updatedNewPhoto()
        {
            $this->validateOnly('newPhoto');
        }
        public function updatedNewVideo()
        {
            $this->validateOnly('newVideo');
        }

        public function update()
        {
            $this->validate();

            // 1. UPDATE FILE (Jika ada upload baru)
            if ($this->newPhoto || $this->newVideo) {

                $path = '';
                $type = '';

                // Cek Tab mana yang aktif & file mana yang ada
                if ($this->mediaType == 'image' && $this->newPhoto) {
                    $path = $this->newPhoto->store('posts/images', 'public');
                    $type = 'image';
                } elseif ($this->mediaType == 'video' && $this->newVideo) {
                    $path = $this->newVideo->store('posts/videos', 'public');
                    $type = 'video';
                }

                // Jika ada file baru valid, update database & hapus file lama
                if ($path) {
                    // Hapus file lama (Opsional, matikan jika takut error permission)
                    // $oldPath = str_replace('storage/', '', $this->post->file_path);
                    // if(Storage::disk('public')->exists($oldPath)) {
                    //    Storage::disk('public')->delete($oldPath);
                    // }

                    $this->post->update([
                        'type' => $type,
                        'file_path' => 'storage/' . $path,
                    ]);
                }
            }

            // 2. UPDATE TEXT & SLUG
            // Cek apakah judul berubah? Jika ya, buat slug baru
            $slug = $this->post->slug;
            if ($this->title !== $this->post->title) {
                $slug = Str::slug($this->title) . '-' . Str::random(5);
            }

            $this->post->update([
                'category_id' => $this->category_id,
                'title'       => $this->title,
                'slug'        => $slug,
                'caption'     => $this->caption,
            ]);

            session()->flash('message', 'Karya berhasil diperbarui!');

            // Redirect kembali ke profil
            return $this->redirect(route('profile'), navigate: true);
        }
    }; ?>

<div class="bg-gray-50 min-h-screen pb-24">

    <div class="bg-white px-4 py-3 border-b border-gray-200 sticky top-0 z-50 flex items-center justify-between shadow-sm">
        <a href="{{ route('profile') }}" wire:navigate class="text-gray-500 hover:text-gray-800 p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>
        <h1 class="font-bold text-lg text-gray-800">Edit Karya</h1>
        <div class="w-6"></div>
    </div>

    <form wire:submit="update" class="p-4 space-y-6">

        <div class="space-y-3">
            <label class="block text-xs font-bold text-gray-500 uppercase">Media</label>

            <div class="flex p-1 bg-gray-200 rounded-lg">
                <button type="button" wire:click="$set('mediaType', 'image')"
                    class="flex-1 py-2 text-sm font-bold rounded-md transition-all {{ $mediaType == 'image' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Foto
                </button>
                <button type="button" wire:click="$set('mediaType', 'video')"
                    class="flex-1 py-2 text-sm font-bold rounded-md transition-all {{ $mediaType == 'video' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Video
                </button>
            </div>

            <div class="relative bg-white p-2 rounded-xl border border-gray-200 shadow-sm">

                @if($mediaType == 'image' && $newPhoto)
                <p class="text-xs text-green-600 font-bold mb-2">Preview Foto Baru:</p>
                <img src="{{ $newPhoto->temporaryUrl() }}" class="w-full h-64 object-contain bg-black rounded-lg">
                <button type="button" wire:click="$set('newPhoto', null)" class="absolute top-4 right-4 bg-red-500 text-white p-1 rounded-full text-xs">Batal</button>

                @elseif($mediaType == 'video' && $newVideo)
                <p class="text-xs text-green-600 font-bold mb-2">Preview Video Baru:</p>
                <video controls src="{{ $newVideo->temporaryUrl() }}" class="w-full h-64 bg-black rounded-lg"></video>
                <button type="button" wire:click="$set('newVideo', null)" class="absolute top-4 right-4 bg-red-500 text-white p-1 rounded-full text-xs">Batal</button>

                @else
                <p class="text-xs text-gray-400 mb-2">Media Saat Ini:</p>

                @if($mediaType == 'image')
                @if($post->type == 'image')
                <img src="{{ asset($post->file_path) }}" class="w-full h-64 object-contain bg-black rounded-lg">
                @else
                <div class="h-32 flex items-center justify-center bg-gray-100 rounded text-gray-400 text-xs">File lama adalah Video. Upload foto baru untuk mengganti.</div>
                @endif

                <div class="mt-3">
                    <label for="editPhoto" class="block w-full py-2 text-center bg-blue-50 text-blue-600 rounded-lg border border-blue-200 font-bold text-sm cursor-pointer hover:bg-blue-100 transition">
                        Ganti Foto
                    </label>
                    <input type="file" id="editPhoto" wire:model="newPhoto" accept="image/*" class="hidden">
                </div>
                @error('newPhoto') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                @else
                @if($post->type == 'video')
                <video controls src="{{ asset($post->file_path) }}" class="w-full h-64 bg-black rounded-lg"></video>
                @else
                <div class="h-32 flex items-center justify-center bg-gray-100 rounded text-gray-400 text-xs">File lama adalah Foto. Upload video baru untuk mengganti.</div>
                @endif

                <div class="mt-3">
                    <label for="editVideo" class="block w-full py-2 text-center bg-blue-50 text-blue-600 rounded-lg border border-blue-200 font-bold text-sm cursor-pointer hover:bg-blue-100 transition">
                        Ganti Video
                    </label>
                    <input type="file" id="editVideo" wire:model="newVideo" accept="video/mp4,video/quicktime" class="hidden">
                </div>
                @error('newVideo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                @endif

                @endif

                <div wire:loading wire:target="newPhoto, newVideo" class="text-blue-600 text-xs font-bold mt-2 animate-pulse">
                    Sedang memproses file...
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 space-y-4">

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul Karya</label>
                <input type="text" wire:model="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm font-semibold">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori</label>
                <div class="relative">
                    <select wire:model="category_id" class="w-full appearance-none px-3 py-2 border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
                        @foreach(Category::all() as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Deskripsi</label>
                <textarea wire:model="caption" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm"></textarea>
                @error('caption') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-2 pb-10">
            <button type="submit"
                wire:loading.attr="disabled"
                class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl shadow-lg hover:bg-blue-700 transition disabled:bg-gray-400 flex justify-center items-center">

                <span wire:loading.remove>Simpan Perubahan</span>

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