<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. PUBLIC ROUTE (Bisa diakses Guest & Member)
// Home ditaruh di luar middleware auth agar tamu bisa lihat feed

Route::middleware('guest')->group(function () {
    Route::livewire('/login', 'pages::auth.login')->name('login');
    Route::livewire('/register', 'pages::auth.register')->name('register');
});

// Tambahkan di dalam middleware 'auth'
Route::middleware('auth')->group(function () {
    Route::livewire('/create', 'pages::post.create')->name('post.create'); // Halaman Upload
    Route::livewire('/profile', 'pages::profile.index')->name('profile');        // Halaman Profil
    Route::livewire('/post/{post}/edit', 'pages::post.edit')->name('post.edit');
});
Route::livewire('/', "pages::home.index")->name('home');
Route::livewire('/post/{category:slug}/{post:slug}', "pages::post.show")->name('post.show');

// Group Route khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Dashboard: /admin
    Route::livewire('/', 'pages::admin.dashboard')->name('admin.dashboard');

    // Kelola Post: /admin/posts
    Route::livewire('/posts', 'pages::admin.manage-posts')->name('admin.posts');
});
// Rute Logout (Perlu controller biasa atau closure)
Route::post('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/');
})->name('logout');
