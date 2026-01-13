<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\SuperAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect('login');
});

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'authenticate'])->name('login.post');
Route::get('login-owner', [AuthController::class, 'showOwnerLoginForm'])->name('login.owner');

// Logout
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Cashier routes
Route::middleware(['auth', 'cashier'])->prefix('cashier')->group(function () {
    Route::get('dashboard', [CashierController::class, 'dashboard'])->name('cashier.dashboard');
    Route::get('products', [CashierController::class, 'products'])->name('cashier.products');
    Route::get('receipt/{id}', [CashierController::class, 'receipt'])->name('cashier.receipt');
    Route::post('transaction', [CashierController::class, 'storeTransaction'])->name('cashier.transaction');
});

// Owner routes
Route::middleware(['auth', 'owner'])->prefix('owner')->group(function () {
    Route::get('dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
    Route::get('cashiers', [OwnerController::class, 'cashiers'])->name('owner.cashiers');
    Route::get('products', [OwnerController::class, 'products'])->name('owner.products');
    Route::get('reports', [OwnerController::class, 'reports'])->name('owner.reports');
});

// Super Admin routes
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->group(function () {
    Route::get('dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');
    Route::get('owners', [SuperAdminController::class, 'owners'])->name('superadmin.owners');
    Route::get('cashiers', [SuperAdminController::class, 'cashiers'])->name('superadmin.cashiers');
    Route::get('activities', [SuperAdminController::class, 'activities'])->name('superadmin.activities');
});
