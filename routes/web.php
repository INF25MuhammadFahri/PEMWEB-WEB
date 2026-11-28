<?php

use App\Http\Controllers\AccountManagerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserAccountController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Dashboard)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.alias');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Akun Pengguna (Semua user yang login)
Route::middleware('auth')->group(function (): void {
    Route::get('/user_account', [UserAccountController::class, 'show'])->name('user_account.show');
    Route::put('/user_account', [UserAccountController::class, 'update'])->name('user_account.update');
});

// Panel Admin (Khusus role admin atau manager)
Route::middleware(['auth', 'role:admin,manager'])->group(function (): void {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/sawah', [AdminController::class, 'storeSawah'])->name('admin.sawah.store');
    Route::delete('/admin/sawah/{sawah}', [AdminController::class, 'destroySawah'])->name('admin.sawah.destroy');
});

// Manajemen Akun (Khusus role manager atau admin)
Route::middleware(['auth', 'role:manager,admin'])->group(function (): void {
    Route::get('/account_manager', [AccountManagerController::class, 'index'])->name('account_manager.index');
    Route::post('/account_manager', [AccountManagerController::class, 'store'])->name('account_manager.store');
    Route::put('/account_manager/{user}', [AccountManagerController::class, 'update'])->name('account_manager.update');
    Route::delete('/account_manager/{user}', [AccountManagerController::class, 'destroy'])->name('account_manager.destroy');
});
