<nav class="fixed bottom-0 z-50 w-full max-w-md bg-white border-t border-gray-200 pb-safe">
    <div class="grid h-16 grid-cols-3 mx-auto font-medium">

        <a href="{{ route('home') }}" wire:navigate class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('home') ? 'text-blue-600' : 'text-gray-400' }}">
            <svg class="w-6 h-6 mb-1 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xs group-hover:text-blue-600">Home</span>
        </a>

        <div class="flex items-center justify-center">
            <a href="{{ auth()->check() ? route('post.create') : route('login') }}" wire:navigate class="inline-flex flex-col items-center justify-center group">
                <div class="bg-blue-600 rounded-full p-3 mb-4 shadow-lg border-4 border-white transition transform active:scale-95 group-hover:bg-blue-700">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
            </a>
        </div>

        @auth
        <a href="{{ route('profile') }}" wire:navigate class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('profile') ? 'text-blue-600' : 'text-gray-400' }}">
            <svg class="w-6 h-6 mb-1 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="text-xs group-hover:text-blue-600">Profil</span>
        </a>
        @else
        <a href="{{ route('login') }}" wire:navigate class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group text-gray-400">
            <svg class="w-6 h-6 mb-1 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
            </svg>
            <span class="text-xs group-hover:text-blue-600">Masuk</span>
        </a>
        @endauth

    </div>
</nav>