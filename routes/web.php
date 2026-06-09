<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LikeController;

// rutes de lapp per imatges, comentaris, likes i perfil

Route::get('/', [HomeController::class, 'index'])->middleware('auth')->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/image/{id}', [HomeController::class, 'show'])->middleware('auth')->name('image.detail');

Route::post('/comment/store', [CommentController::class, 'store'])->middleware('auth')->name('comment.store');
Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->middleware('auth')->name('comment.destroy');
Route::get('/comment/{id}/edit', [CommentController::class, 'edit'])->middleware('auth')->name('comment.edit');
Route::put('/comment/{id}', [CommentController::class, 'update'])->middleware('auth')->name('comment.update');

Route::post('/image/store', [ImageController::class, 'store'])->middleware('auth')->name('image.store');

Route::delete('/image/{id}', [ImageController::class, 'destroy'])->middleware('auth')->name('image.destroy');

Route::get('/image/{id}/edit', [ImageController::class, 'edit'])->middleware('auth')->name('image.edit');

Route::put('/image/{id}', [ImageController::class, 'update'])->middleware('auth')->name('image.update');

Route::post('/image/{id}/like', [LikeController::class, 'like'])->middleware('auth')->name('image.like');

Route::delete('/image/{id}/unlike', [LikeController::class, 'unlike'])->middleware('auth')->name('image.unlike');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';