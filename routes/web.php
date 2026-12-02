<?php

use App\Http\Controllers\CampusController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AdminController;

Route::get('/media/{path}', function (string $path) {
    abort_unless(Storage::disk('uploads')->exists($path), 404);

    return Storage::disk('uploads')->response($path);
})->where('path', '.*')->name('media.show');

Route::get('/', [PostController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
     Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update');
    Route::get('/login', [CampusController::class, 'showLogin'])->name('login');
    Route::post('/login', [CampusController::class, 'login']);
    Route::get('/register', [CampusController::class, 'showRegister'])->name('register');
    Route::post('/register', [CampusController::class, 'register']);
});

Route::post('/logout', [CampusController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    
    Route::patch('/posts/{post}', [PostController::class, 'update'])->name('posts.update');

    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::patch('/posts/{post}/status', [PostController::class, 'toggleStatus'])->name('posts.status');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/profile', [CampusController::class, 'profile'])->name('profile');
    Route::patch('/profile', [CampusController::class, 'updateProfile'])->name('profile.update');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::delete('/posts/{post}', [AdminController::class, 'destroyPost'])->name('posts.destroy');
});

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');