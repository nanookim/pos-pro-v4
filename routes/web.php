<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| Tambahan Rute POS (Point of Sale)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Manajemen Produk (CRUD)
    // Route::resource('products', ProductController::class);

    // Transaksi Kasir
    // Route::get('/pos', [TransactionController::class, 'index'])->name('pos.index');
    // Route::post('/pos/checkout', [TransactionController::class, 'store'])->name('pos.checkout');

    // Manajemen User (Admin Only)
    // Route::middleware('can:manage-users')->group(function () {
    //     Route::resource('users', UserController::class);
    // });
});
