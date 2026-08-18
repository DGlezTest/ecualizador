<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TestCaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BugController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; 

// Rutas para la Matriz de Pruebas
Route::resource('test-cases', TestCaseController::class);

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
    Route::get('/', [BugController::class, 'index'])->name('bug.index');
    Route::get('/bug/create', [BugController::class, 'create'])->name('bug.create');
    Route::post('/bug', [BugController::class, 'store'])->name('bug.store');

    // Rutas para la gestión de usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');

   // Ruta para limpiar/leer las notificaciones vía AJAX
    Route::post('/notificaciones/leer', function() {
        \Illuminate\Support\Facades\Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    })->name('notifications.read');

    Route::patch('/bug/{bug}', [BugController::class, 'update'])
    ->name('bug.updateStatus')
    ->where('bug', '[0-9]+');
});

require __DIR__.'/auth.php';