<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RealtimeController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for Yan's Food Mobile & Web Integration
|--------------------------------------------------------------------------
*/

// Autentikasi Kasir / Admin
Route::post('/login', [AuthController::class, 'login']);

// Real-Time Sync & Streaming (Bisa dikonsumsi oleh Mobile & Web Admin)
Route::get('/realtime/sync', [RealtimeController::class, 'sync']);
Route::get('/realtime/stream', [RealtimeController::class, 'stream']);

// Katalog Produk & Kategori
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Endpoint Ringkasan Hari Ini (Bisa diakses publik / mobile dashboard)
Route::get('/dashboard/public', [DashboardController::class, 'index']);
Route::get('/transactions/today/public', [TransactionController::class, 'today']);

// Rute Terproteksi (Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Profil kasir & logout
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard Real-Time KPI
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Transaksi Kasir
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/today', [TransactionController::class, 'today']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);
    Route::post('/transactions', [TransactionController::class, 'store']);
});
