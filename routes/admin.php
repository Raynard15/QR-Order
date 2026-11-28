<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Kitchen\OrderController as KitchenOrderController;
use Illuminate\Support\Facades\Route;

// Owner
Route::middleware(['auth', 'cafe.active', 'role:owner'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    });

// Kasir (owner juga boleh)
Route::middleware(['auth', 'cafe.active', 'role:owner,kasir'])
    ->prefix('kasir')->name('cashier.')
    ->group(function () {
        Route::get('/', [CashierOrderController::class, 'index'])->name('index');
    });

// Dapur (owner juga boleh)
Route::middleware(['auth', 'cafe.active', 'role:owner,dapur'])
    ->prefix('dapur')->name('kitchen.')
    ->group(function () {
        Route::get('/', [KitchenOrderController::class, 'index'])->name('index');
    });