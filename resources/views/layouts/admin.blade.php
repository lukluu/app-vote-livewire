<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Votegram</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-6 text-xl font-bold border-b border-slate-800">
                ADMIN PANEL
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="block px-4 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600' : '' }}">
                    📊 Dashboard
                </a>
                <a href="{{ route('admin.posts') }}" wire:navigate class="block px-4 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.posts') ? 'bg-blue-600' : '' }}">
                    📝 Kelola Postingan
                </a>
            </nav>
            <div class="p-4 border-t border-slate-800">
                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-400 hover:text-white">
                    ← Kembali ke Website
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm border-b border-gray-200 p-4 flex justify-between items-center">
                <h2 class="font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h2>
                <div class="text-sm font-bold">{{ Auth::user()->name }}</div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>

</html>