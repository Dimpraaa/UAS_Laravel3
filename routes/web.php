<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes Autentikasi (Guest)
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes yang Membutuhkan Login (Admin & Kasir)
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');

    // Fitur Kasir (Transaksi Baru)
    Route::get('/transaction', [TransactionController::class, 'create'])->name('transaction.create');
    Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');

    // Fitur Riwayat & Detail Struk (Bisa diakses Kasir & Admin)
    Route::get('/history', [TransactionController::class, 'history'])->name('history');
    Route::get('/transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');

    // Route Profil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // --- GROUP KHUSUS ADMIN ---
    Route::middleware(IsAdmin::class)->group(function () {
        // Manajemen Produk
        Route::resource('products', ProductController::class);
        Route::resource('users', UserController::class);
        Route::get('/report', [ReportController::class, 'index'])->name('report');

        Route::get('/settings', [ReportController::class, 'settings'])->name('settings.index');
        Route::put('/settings', [ReportController::class, 'updateSettings'])->name('settings.update');
    });

});