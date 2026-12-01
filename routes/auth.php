<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\ForcePasswordChangeController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Register publik pelanggan disiapkan di Tahap 2 dan dibuka di Tahap 3 setelah Spatie Permission terpasang:
    // Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    // Route::post('register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('wajib-ganti-password', [ForcePasswordChangeController::class, 'edit'])
        ->name('password.force.edit');

    Route::put('wajib-ganti-password', [ForcePasswordChangeController::class, 'update'])
        ->name('password.force.update');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->middleware('password.changed')
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store'])
        ->middleware('password.changed');

    Route::put('password', [PasswordController::class, 'update'])
        ->middleware('password.changed')
        ->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
