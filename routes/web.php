<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BillingPackageController;
use App\Http\Controllers\ComputerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\FnbItemController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberHistoryController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PcCategoryController;
use App\Http\Controllers\SessionFnbOrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect('/dashboard')
        : redirect('/login');
});

// Route untuk tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route umum semua user terautentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/billing/{session}/receipt', [BillingController::class, 'receipt'])->name('billing.receipt');
});

// Route khusus Member
Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/my-sessions', [MemberHistoryController::class, 'index'])->name('member.sessions.index');
});

// Route untuk Admin & Operator
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    Route::resource('members', MemberController::class)->except(['show', 'destroy']);
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/start', [BillingController::class, 'startSession'])->name('billing.start');
    Route::get('/billing/{session}', [BillingController::class, 'show'])->name('billing.show');
    Route::post('/billing/{session}/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::post('/billing/{session}/fnb', [SessionFnbOrderController::class, 'store'])->name('billing.fnb.store');
    Route::patch('/billing/{session}/fnb/{order}/deliver', [SessionFnbOrderController::class, 'markDelivered'])->name('billing.fnb.deliver');
    Route::delete('/billing/{session}/fnb/{order}', [SessionFnbOrderController::class, 'destroy'])->name('billing.fnb.destroy');
});

// Route khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('pc-categories', PcCategoryController::class)->except(['show']);
    Route::resource('computers', ComputerController::class)->except(['show']);

    Route::patch('billing-packages/{billing_package}/toggle', [BillingPackageController::class, 'toggleStatus'])
        ->name('billing-packages.toggle');
    Route::resource('billing-packages', BillingPackageController::class)->except(['show']);

    Route::resource('fnb-items', FnbItemController::class)->except(['show']);

    Route::resource('operators', OperatorController::class)->except(['show']);
    Route::delete('members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/reports/financial', [FinancialReportController::class, 'index'])->name('reports.financial');
});
