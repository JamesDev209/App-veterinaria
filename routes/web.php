<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerificationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\InitialPasswordSetupController;
use App\Http\Controllers\PetsDashboardController;


// Ruta principal: redirige al login o al dashboard según el estado del usuario
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('pets.dashboard')
        : redirect()->route('login');
});


// Rutes profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Ruta para mostrar la pantalla de verificación del código
Route::get('/verify-account', function () {
    return Inertia::render('Auth/VerifyAccount', [
        'email' => Auth::user()->email,
    ]);
})->middleware(['auth'])->name('verify.account');

// POST: Verificar código
Route::post('/verify-code', [VerificationController::class, 'verifyCode'])
    ->middleware(['auth'])
    ->name('verify.code');

// POST: Reenviar código de verificación
Route::post('/resend-verification-code', [VerificationController::class, 'resend'])
    ->middleware(['auth'])
    ->name('verify.resend');

// GET: Mostrar vista para establecer nueva contraseña con Inertia
Route::get('/set-password', function () {
    return Inertia::render('Auth/SetPassword', [
        'email' => Auth::user()->email
    ]);
})->middleware('auth')->name('password.create');

// POST: Guardar nueva contraseña
Route::post('/set-password', [InitialPasswordSetupController::class, 'store'])
    ->middleware('auth')
    ->name('password.store');

// Ruta para dashboard de mascotas
Route::get('/pets-dashboard', function () {
    return Inertia::render('Pets/PetsDashboard');
})->middleware(['auth', 'verified'])->name('pets.dashboard');

// Ruta para mostrar todas las mascotas

Route::get('/pets', [PetsDashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('pets-dashboard');

// Ruta para crear mascotas
Route::middleware(['auth', 'verified'])->post('/pets', [PetController::class, 'store'])->name('pets.store');


Route::delete('/pets/{pet}', [PetController::class, 'destroy'])->name('pets.destroy');


// Rutas de registro
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register.form');  // Mostrar formulario de registro
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');  // Procesar registro


require __DIR__.'/auth.php';
