<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/dashboard',[PostController::class, 'index'])->name('dashboard');

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/show/{post}', [PostController::class, 'show'])->name('posts.show');
Route::middleware('auth')->group(function () {

    Route::get('/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/store', [PostController::class, 'store'])->name('posts.store');
    Route::get('/edit/{post}', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/update/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/destroy/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/trashed', [PostController::class, 'trashed'])->name('posts.trashed');
    Route::post('/restore/{id}', [PostController::class, 'restore'])->name('posts.restore');
    Route::delete('/forceDelete/{id}', [PostController::class, 'forceDelete'])->name('posts.forceDelete');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
