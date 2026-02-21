<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Post;

new
    #[Layout('layouts.admin')]
    #[Title('Kelola Postingan')]
    class extends Component {
        use WithPagination;

        public $search = '';
        public $filterStatus = '';

        public function updatedSearch()
        {
            $this->resetPage();
        }

        public function updateStatus($postId, $status)
        {
            $post = Post::find($postId);
            if ($post) {
                $post->update(['status' => $status]);
            }
        }

        public function deletePost($postId)
        {
            $post = Post::find($postId);
            if ($post) {
                // Hapus file fisik jika perlu
                // Storage::disk('public')->delete(str_replace('storage/', '', $post->file_path));
                $post->delete();
            }
        }

        public function with(): array
        {
            return [
                'posts' => Post::with('user', 'category')
                    ->when($this->search, fn($q) => $q->where('title', 'like', '%' . $this->search . '%'))
                    ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
                    ->latest()
                    ->paginate(10)
            ];
        }
    }; ?>

<div>
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6 flex justify-between items-center gap-4">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari Judul..." class="px-4 py-2 border rounded-lg w-full max-w-sm">

        <select wire:model.live="filterStatus" class="px-4 py-2 border rounded-lg">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="active">Active</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-500 uppercase font-bold border-b">
                <tr>
                    <th class="px-6 py-3">Media</th>
                    <th class="px-6 py-3">Judul & User</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($posts as $post)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 w-24">
                        @if($post->type == 'image')
                        <img src="{{ asset($post->file_path) }}" class="h-16 w-16 object-cover rounded bg-gray-100">
                        @else
                        <div class="h-16 w-16 bg-gray-900 text-white flex items-center justify-center rounded text-xs">Video</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-gray-900">{{ $post->title }}</div>
                        <div class="text-gray-500 text-xs">Oleh: {{ $post->user->name }} • {{ $post->category->name }}</div>
                        <div class="text-gray-400 text-[10px] mt-1">{{ $post->created_at->format('d M Y H:i') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($post->status == 'active')
                        <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded">Active</span>
                        @elseif($post->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded">Pending</span>
                        @else
                        <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded">Rejected</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        @if($post->status != 'active')
                        <button wire:click="updateStatus({{ $post->id }}, 'active')" class="text-green-600 hover:text-green-800 font-bold text-xs border border-green-200 bg-green-50 px-2 py-1 rounded">
                            Approve
                        </button>
                        @endif

                        @if($post->status != 'rejected')
                        <button wire:click="updateStatus({{ $post->id }}, 'rejected')" class="text-orange-600 hover:text-orange-800 font-bold text-xs border border-orange-200 bg-orange-50 px-2 py-1 rounded">
                            Reject
                        </button>
                        @endif

                        <button wire:click="deletePost({{ $post->id }})" wire:confirm="Hapus permanen?" class="text-red-600 hover:text-red-800 font-bold text-xs border border-red-200 bg-red-50 px-2 py-1 rounded">
                            Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Tidak ada data ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>