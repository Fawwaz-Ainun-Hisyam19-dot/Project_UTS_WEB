<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BerandaController;
use App\Http\Controllers\Api\DompetController;
use App\Http\Controllers\Api\FileStorageController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index']);

    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('dompet', DompetController::class);
    Route::apiResource('transaksi', TransaksiController::class);
    // Endpoint POST alternatif untuk update transaksi beserta file multipart/form-data di Postman
    Route::post('/transaksi/{id}', [TransaksiController::class, 'update']);

    Route::prefix('files')->group(function () {
        Route::get('/', [FileStorageController::class, 'index']);
        Route::post('/upload', [FileStorageController::class, 'upload']);
        Route::get('/download/{filename}', [FileStorageController::class, 'download']);
        Route::delete('/{filename}', [FileStorageController::class, 'destroy']);
    });
});
