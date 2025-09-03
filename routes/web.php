<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ---------------------
// Public welcome page
// ---------------------
Route::get('/', function () {
    return view('welcome');
})->name('welcome');


// ---------------------
// Auth-protected pages
// ---------------------
Route::middleware(['auth'])->group(function () {
    // Blog posts (except show)
    Route::resource('posts', PostController::class)->except(['show']);

    // Profile routes
    Route::get('/profile-settings', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile-settings', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile-settings', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});



// ---------------------
// Admin-only routes
// ---------------------
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Posts management
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts.index');
    Route::get('/posts/{post}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
    Route::put('/posts/{post}', [AdminController::class, 'updatePost'])->name('admin.posts.update');
    Route::delete('/posts/{post}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/logs', [AdminController::class, 'logs'])->name('admin.logs');
});




// ---------------------
// Auth routes (Breeze/Fortify)
// ---------------------
require __DIR__.'/auth.php';
