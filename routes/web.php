<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin

Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':Admin'])
->get('/medecin/dashboard', function () {
        return view('Admin.dashboard');
    })->name('Admin.dashboard');

// Médecin

Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':medecin'])
->get('/medecin/dashboard', function () {
    return view('medecin.dashboard');
    })->name('medecin.dashboard');
    
    
// Secrétaire
Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':secretaire'])
->get('/secretaire/dashboard', function () {
        return view('secretaire.dashboard');
    })->name('secretaire.dashboard');


// Patient
Route::middleware([\App\Http\Middleware\RoleMiddleware::class.':patient'])
    ->get('/patient/dashboard', function () {
        return view('patient.dashboard');
    })->name('patient.dashboard');



require __DIR__.'/auth.php';
