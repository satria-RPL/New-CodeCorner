<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PopularController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupPostController;
use App\Http\Controllers\PostChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// routes/web.php
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts', [PostController::class, 'store']);
Route::post('/posts/{post}/like', [PostController::class, 'like']);
Route::get('/tags/{tag}', [PostController::class, 'showTag']);
Route::delete('/posts/{id}/delete', [PostController::class, 'destroy'])->name('posts.destroy');
Route::post('/posts/{post}/save', [PostController::class, 'save']);

Route::post('/comments', [CommentController::class, 'store']);

// routes/web.php
Route::post('/upload-image', [PostController::class, 'uploadImage'])->name('upload.image');
Route::get('/popular', [PopularController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/popular', [App\Http\Controllers\PopularController::class, 'index'])->name('popular.index');

Route::resource('groups', GroupController::class);
Route::post('/groups/{id}/join', [GroupController::class, 'join'])->name('groups.join');

// routes/web.php
Route::post('/profile/upload-photo', function (\Illuminate\Http\Request $request) {
    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('profile_photos', 'public');
        session(['profile_photo' => asset('storage/' . $path)]);
    }
    return back();
});

// routes/web.php
Route::get('/groups/category/{category}', [GroupController::class, 'category'])->name('groups.category');
Route::get('/groups/{group}/posts', [GroupController::class, 'posts'])->name('groups.posts');
Route::post('/profile/update', function (\Illuminate\Http\Request $request) {
    // Simpan foto ke storage
    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('profile', 'public');
        session(['profile_photo' => $path]);
    }
    // Simpan nama ke session
    session(['profile_name' => $request->nama]);
    return back();
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/groups/{group}/chat', [PostChatController::class, 'index'])->name('groups.chat');
Route::post('/groups/{group}/chat', [PostChatController::class, 'store'])->name('groups.chat.store');

require __DIR__.'/auth.php';
