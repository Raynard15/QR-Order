<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Kitchen\OrderController as KitchenOrderController;
use Illuminate\Support\Facades\Route;

// Owner
Route::middleware(['auth', 'cafe.active', 'role:owner'])
    ->prefix('admin')->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except('show');

        Route::resource('users', UserController::class)->except('show');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('menus', MenuController::class)->except('show');
        Route::patch('menus/{menu}/toggle', [MenuController::class, 'toggle'])->name('menus.toggle');

        Route::get('tables/print', [TableController::class, 'printAll'])->name('tables.print');
        Route::resource('tables', TableController::class)->except('show');
        Route::get('tables/{table}/qr', [TableController::class, 'qr'])->name('tables.qr');
        Route::post('tables/{table}/regenerate', [TableController::class, 'regenerate'])->name('tables.regenerate');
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

// Kasir (owner juga boleh)
Route::middleware(['auth', 'cafe.active', 'role:owner,kasir'])
    ->prefix('kasir')->name('cashier.')
    ->group(function () {
        Route::get('/', [CashierOrderController::class, 'index'])->name('index');
        Route::get('/poll', [CashierOrderController::class, 'poll'])->name('poll');
        Route::patch('/orders/{order}/status', [CashierOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/orders/{order}/pay-cash', [CashierOrderController::class, 'markCashPaid'])->name('orders.pay-cash');
    });

// Dapur (owner juga boleh)
Route::middleware(['auth', 'cafe.active', 'role:owner,dapur'])
    ->prefix('dapur')->name('kitchen.')
    ->group(function () {
        Route::get('/', [KitchenOrderController::class, 'index'])->name('index');
        Route::get('/poll', [KitchenOrderController::class, 'poll'])->name('poll');
        Route::patch('/orders/{order}/status', [KitchenOrderController::class, 'updateStatus'])->name('orders.status');
    });
