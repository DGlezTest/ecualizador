<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BugController; // <-- Importamos tu controlador
use Illuminate\Support\Facades\Route;

// Pantalla de bienvenida (la que tiene los botones de Login/Register)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard por defecto de Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// TODAS LAS RUTAS PROTEGIDAS (Requieren inicio de sesión)
Route::middleware('auth')->group(function () {
    
    // Rutas del perfil de usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tus rutas de la Matriz de Bugs (¡Añadidas aquí adentro!)
    Route::get('/bug', [BugController::class, 'index'])->name('bug.index');
    Route::get('/', [BugController::class, 'create'])->name('bug.create');
    Route::post('/bug', [BugController::class, 'store'])->name('bug.store');

    Route::patch('/bug/{bug}', [BugController::class, 'update'])->name('bug.updateStatus');

});

require __DIR__.'/auth.php';