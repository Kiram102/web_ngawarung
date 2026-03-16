<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\TransaksiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/{id}', [ProdukController::class, 'show']);
Route::get('/kategori', [KategoriController::class, 'index']);

Route::post('/transaksi', [TransaksiController::class, 'store']);
Route::post('/midtrans/snap-token', [TransaksiController::class, 'createSnapToken']);
Route::post('/midtrans/verify', [TransaksiController::class, 'verifyPayment']);
});




use App\Http\Controllers\MidtransCallbackController;
Route::post('/midtrans-callback', [MidtransCallbackController::class, 'handleNotification']);
