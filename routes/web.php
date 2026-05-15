<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

// ======================
// PUBLIC (TANPA LOGIN)
// ======================
Route::get('/', function () {
    return view('user.home');
});

Route::get('/produk', [ProductController::class, 'publicIndex']);
Route::get('/produk/{id}', [ProductController::class, 'show']);

Route::get('/tentang-umkm', [UmkmController::class, 'tentang'])->name('tentang-umkm');

Route::redirect('/umkm', '/tentang-umkm', 301);


// ======================
// USER (LOGIN)
// ======================
Route::middleware('auth')->group(function () {

    // Redirect ke admin untuk admin, dashboard untuk user biasa
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect('/admin');
        }
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ======================
// ADMIN ONLY
// ======================
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Products CRUD — named "products.*"
    Route::resource('/admin/products', ProductController::class)
         ->names('products');

    // User management
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');

    Route::post('/admin/sales', [SaleController::class, 'store']);

    Route::get('/admin/umkm/edit', [UmkmController::class, 'editResume'])->name('admin.umkm.edit');
    Route::put('/admin/umkm', [UmkmController::class, 'updateResume'])->name('admin.umkm.update');
});


// ======================
// AUTH SYSTEM
// ======================
require __DIR__.'/auth.php';
