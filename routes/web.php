<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ScrimController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:user'])->group(function () {
    Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('games', GameController::class)->except('show');
    Route::resource('scrims', ScrimController::class)->except(['index', 'show']);
    Route::put('/registrations/{registration}', [RegistrationController::class, 'update'])->name('registrations.update');
});

Route::get('/scrims', [ScrimController::class, 'index'])->name('scrims.index');
Route::get('/scrims/{scrim}', [ScrimController::class, 'show'])->name('scrims.show');

require __DIR__.'/auth.php';
