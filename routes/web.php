<?php

use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('tracking.index'))->name('home');
Route::get('/tracking', fn () => view('tracking.index'))->name('tracking.index');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'password.changed'])
    ->name('dashboard');

Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/teknisi/dashboard', fn () => view('teknisi.dashboard'))
        ->middleware('role:teknisi')
        ->name('teknisi.dashboard');

    Route::get('/pelanggan/dashboard', fn () => view('pelanggan.dashboard'))
        ->middleware('role:pelanggan')
        ->name('pelanggan.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
