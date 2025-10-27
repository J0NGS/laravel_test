<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\PlayerController;

Route::get('/', [TeamController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rotas de TIMES protegidas (create, store, edit, update, destroy)
    Route::resource('teams', TeamController::class)->except(['index', 'show']);
    
    // Rotas de JOGADORES protegidas
    Route::resource('jogadores', PlayerController::class)->except(['index', 'show']);
});

// --- ROTAS PÚBLICAS DE TIMES ---
Route::resource('teams', TeamController::class)->only(['index', 'show']);

// --- ROTAS PÚBLICAS DE JOGADORES ---
Route::resource('jogadores', PlayerController::class)->only(['index', 'show']);
require __DIR__.'/auth.php';
