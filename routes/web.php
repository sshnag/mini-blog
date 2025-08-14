<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Livewire\Auth\Login as AuthLogin;
use App\Http\Livewire\Auth\Register as AuthRegister;
use App\Livewire\Admin\CommentsManagement;
use App\Livewire\Admin\PostsManagement;
use App\Livewire\Admin\UsersManagement;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Posts\PostFeed;
use App\Livewire\Posts\PostShow;
use App\Livewire\UserProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Logout Route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/list', [PostController::class, 'postslist'])->name('posts.list');
Route::get('/posts/{slug}', PostShow::class)->name('posts.show');
    Route::get('/profile/{user}', [ProfileController::class, 'index'])->name('profile');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/posts', PostsManagement::class)->name('posts');
    Route::get('/comments', CommentsManagement::class)->name('comments');
    Route::get('/users', UsersManagement::class)->name('users');
});
