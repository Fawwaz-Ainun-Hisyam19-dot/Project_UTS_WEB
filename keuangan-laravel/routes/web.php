<?php

use App\Http\Controllers\Web\BerandaController;
use App\Http\Controllers\Web\DompetController;
use App\Http\Controllers\Web\KategoriController;
use App\Http\Controllers\Web\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::resource('kategori', KategoriController::class)->except(['show']);
Route::resource('dompet', DompetController::class)->except(['show']);
Route::resource('transaksi', TransaksiController::class)->except(['show']);
