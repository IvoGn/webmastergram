<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\GithubAuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\TimelineController;

// Homepage Route
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('timeline');
    }

    return view('home');
})->name('home');

// Timeline after Login
Route::get('/dashboard', function () {
    return redirect()->route('timeline');
})->middleware(['auth'])->name('dashboard');

// Github Routes
Route::get('/auth/github/redirect', [GithubAuthController::class, 'redirect'])->name('auth.github.redirect');
Route::get('/auth/github/callback', [GithubAuthController::class, 'callback'])->name('auth.github.callback');

// Profile Routes
Route::get('/users/{user:username}', [ProfileController::class, 'show'])
    ->name('profile.show');

// Post Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
});

// Post Detail Routes
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::middleware(['auth'])->group(function () {
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');
    Route::delete('/posts/{post}/like', [PostController::class, 'unlike'])->name('posts.unlike');
});

// Follow Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/users/{user:username}/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/users/{user:username}/follow', [FollowController::class, 'destroy'])->name('follow.destroy');
});


// Timeline Route
Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
