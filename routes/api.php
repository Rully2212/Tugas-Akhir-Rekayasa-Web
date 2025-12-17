<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\PelangganController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di sini memiliki prefix '/api' secara default
|
*/

// 1. ROUTE OTENTIKASI (Public)
// Endpoint: POST /api/login
Route::post('/login', [AuthController::class, 'login']);

// 2. ROUTE CRUD (Dilindungi oleh Sanctum)
// Semua route di dalam group ini akan memerlukan Bearer Token
Route::middleware('auth:sanctum')->group(function () {

    // Opsional: Cek user yang sedang login (berguna untuk debugging token)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- CRUD PRODUK ---
    // Persyaratan Routing: /produk/*
    Route::post('/produk/create', [ProdukController::class, 'store']);
    Route::get('/produk/read', [ProdukController::class, 'index']);
    Route::put('/produk/update', [ProdukController::class, 'update']);
    Route::delete('/produk/delete', [ProdukController::class, 'destroy']);

    // --- CRUD KATEGORI ---
    // Persyaratan Routing: /kategori/*
    Route::post('/kategori/create', [KategoriController::class, 'store']);
    Route::get('/kategori/read', [KategoriController::class, 'index']);
    Route::put('/kategori/update', [KategoriController::class, 'update']);
    Route::delete('/kategori/delete', [KategoriController::class, 'destroy']);

    // --- CRUD PELANGGAN ---
    // Persyaratan Routing: /pelanggan/*
    Route::post('/pelanggan/create', [PelangganController::class, 'store']);
    Route::get('/pelanggan/read', [PelangganController::class, 'index']);
    Route::put('/pelanggan/update', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/delete', [PelangganController::class, 'destroy']);
});