<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/browse', [PageController::class, 'browse'])->name('browse');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/hi', [PageController::class, 'hi'])->name('hi');


Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.manage-games'),
        default => redirect()->route('home'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/user/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/user/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/game/{slug}', [PageController::class, 'game'])->name('game.show');
    Route::get('/log', [PageController::class, 'log'])->name('log');
    Route::post('/log', [PageController::class, 'storeLog'])->name('log.store');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');

    Route::get('/manage-games', [AdminController::class, 'index'])->name('manage-games');
    Route::get('/manage-games/create', [AdminController::class, 'create'])->name('manage-games.create');
    Route::post('/manage-games', [AdminController::class, 'store'])->name('manage-games.store');

    Route::get('/manage-games/trash', [AdminController::class, 'trashedGames'])->name('manage-games.trash');

    Route::get('/manage-games/{game}/edit', [AdminController::class, 'edit'])->name('manage-games.edit');
    Route::put('/manage-games/{game}', [AdminController::class, 'update'])->name('manage-games.update');
    Route::delete('/manage-games/{game}', [AdminController::class, 'destroy'])->name('manage-games.destroy');

    Route::patch('/manage-games/{game}/restore', [AdminController::class, 'restoreGame'])
        ->withTrashed()->name('manage-games.restore');
    Route::delete('/manage-games/{game}/force', [AdminController::class, 'forceDeleteGame'])
        ->withTrashed()->name('manage-games.force-delete');

    Route::get('/manage-users', [AdminController::class, 'manageUsers'])->name('manage-users');
});

require __DIR__.'/auth.php';