<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route khusus Admin & Operator (akan diisi pada tahap berikutnya)
    // Route::middleware(['role:admin,operator'])->group(function () {
    //     ...
    // });

    // Route khusus Admin (akan diisi pada tahap berikutnya)
    // Route::middleware(['role:admin'])->group(function () {
    //     ...
    // });
});
