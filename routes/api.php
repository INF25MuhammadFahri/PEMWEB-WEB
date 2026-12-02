<?php

use App\Http\Controllers\Api\ResourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'timestamp' => now()->timestamp * 1000,
]));

Route::get('/databaseStatus', function () {
    try {
        DB::connection()->getPdo();

        return response()->json(['valid' => true, 'initialized' => true]);
    } catch (\Throwable $e) {
        return response()->json(['valid' => false, 'initialized' => false, 'message' => $e->getMessage()], 503);
    }
});

// Auth API
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/logout', [AuthController::class, 'apiLogout']);

// Data Gabungan untuk Dashboard
Route::get('/joined', [DashboardController::class, 'joined']);

// Resource CRUD API (GET publik, mutasi dilindungi auth & role admin/manager)
Route::get('/{resource}', [ResourceController::class, 'index'])
    ->where('resource', 'data_sawah|wilayah|infrastruktur|kandidat_lokasi|status_lahan|pemilik|kabupaten_kota|jenis_pengairan');

Route::middleware(['auth', 'role:admin,manager'])->group(function (): void {
    Route::post('/{resource}', [ResourceController::class, 'store'])
        ->where('resource', 'data_sawah|wilayah|infrastruktur|kandidat_lokasi|status_lahan|pemilik|kabupaten_kota|jenis_pengairan');
    Route::put('/{resource}', [ResourceController::class, 'update'])
        ->where('resource', 'data_sawah|wilayah|infrastruktur|kandidat_lokasi|status_lahan|pemilik|kabupaten_kota|jenis_pengairan');
    Route::delete('/{resource}', [ResourceController::class, 'destroy'])
        ->where('resource', 'data_sawah|wilayah|infrastruktur|kandidat_lokasi|status_lahan|pemilik|kabupaten_kota|jenis_pengairan');
});
