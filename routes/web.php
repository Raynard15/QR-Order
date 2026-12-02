<?php

use App\Enums\UserRole;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\MenuController as CustomerMenuController;
use App\Http\Controllers\Customer\OrderStatusController;

Route::get('/', function () {
    return view('welcome');
});

// Setelah login, arahkan sesuai role
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    $role = $role instanceof UserRole ? $role->value : $role;

    return match ($role) {
        'owner' => redirect()->route('admin.dashboard'),
        'kasir' => redirect()->route('cashier.index'),
        'dapur' => redirect()->route('kitchen.index'),
        default => abort(403, 'Role tidak dikenali.'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('m/{cafe:slug}')->name('customer.')->group(function () {
    Route::get('/', [CustomerMenuController::class, 'index'])->name('menu');

    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders/{kodeOrder}', [OrderStatusController::class, 'show'])->name('orders.show');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';