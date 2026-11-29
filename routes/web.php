<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingPackageController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FnbItemController;
use App\Http\Controllers\PcCategoryController;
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
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('pc-categories', PcCategoryController::class)->except(['show']);
    Route::resource('computers', ComputerController::class)->except(['show']);

    Route::patch('billing-packages/{billing_package}/toggle', [BillingPackageController::class, 'toggleStatus'])
        ->name('billing-packages.toggle');
    Route::resource('billing-packages', BillingPackageController::class)->except(['show']);

    Route::resource('fnb-items', FnbItemController::class)->except(['show']);
});
