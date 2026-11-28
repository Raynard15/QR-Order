<?php

use App\Enums\UserRole;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';