<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\Admin\PostController;

// ----- ROUTE HALAMAN PUBLIK PORTAL -----
Route::get('/', [PortalController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [PortalController::class, 'show'])->name('post.show');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard bawaan (atau kustom)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Post / Berita
    Route::resource('posts', PostController::class);
});

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
