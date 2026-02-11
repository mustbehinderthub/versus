<?php

use App\Http\Controllers\BattleController;
use App\Http\Controllers\CategoryEntryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

Route::get('/profile/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Battle routes
    Route::get('/battle', [BattleController::class, 'index'])->name('battle.index');
    Route::get('/battle/show', [BattleController::class, 'show'])->name('battle.show');
    Route::post('/battle/vote', [BattleController::class, 'store'])->name('battle.vote');

    // Leaderboard routes
    Route::get('/leaderboard', [LeaderboardController::class, 'global'])->name('leaderboard.global');
    Route::get('/leaderboard/{category:slug}', [LeaderboardController::class, 'category'])->name('leaderboard.category');

    // Category entry routes
    Route::post('/categories/entry', [CategoryEntryController::class, 'store'])->name('categories.entry.store');
    Route::delete('/categories/entry/{entry}', [CategoryEntryController::class, 'destroy'])->name('categories.entry.destroy');

    // Categories index
    Route::get('/categories', function () {
        return Inertia::render('Categories/Index', [
            'categories' => Category::active()->orderBy('sort_order')->get(),
        ]);
    })->name('categories.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.updateProfile');
    Route::post('/profile/image', [ProfileController::class, 'uploadImage'])->name('profile.uploadImage');
    Route::delete('/profile/image/{image}', [ProfileController::class, 'deleteImage'])->name('profile.deleteImage');
});

require __DIR__.'/auth.php';
