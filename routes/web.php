<?php

use App\Http\Controllers\Admin\BayarHutangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HutangController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ManajemenUangController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\StokKeluarController;
use App\Http\Controllers\Admin\StokMasukController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\Akses;
use App\Livewire\Kasir;
use Illuminate\Support\Facades\Route;



Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('login');
    Route::post('/', [LoginController::class, 'store'])->name('login.pos');
});

Route::post('/logout', [LoginController::class,'logout'])
    ->middleware('auth')
    ->name('logout');

Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => ['auth', Akses::class]
], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('produk', ProdukController::class);
    Route::get('/barcode/{id}', [ProdukController::class, 'barcode_pdf'])->name('barcodesingle');
    Route::get('/barcode', [ProdukController::class, 'all_barcode'])->name('barcodeall');
    Route::resource('manajemen', ManajemenUangController::class)->parameters([
        'manajemen' => 'manajemen'
    ]);
    Route::get('/pdf-keuangan',[ManajemenUangController::class,'allpdf'])->name('pdf-keuangan');
    Route::resource('pelanggan', PelangganController::class);
    Route::get('/pdf-pelanggan',[PelangganController::class,'allpdf'])->name('pdf-pelanggan');

    Route::resource('hutang',HutangController::class);
    Route::resource('bayar',BayarHutangController::class);
   

    Route::resource('stokm',StokMasukController::class)->parameters([
        'stokm' => 'stokMasuk'
    ]);
    Route::get('/pdf-stok_masuk',[StokMasukController::class,'allpdf'])->name('pdf-stok_masuk');
    Route::resource('stokk',StokKeluarController::class)->parameters([
        'stokk' => 'stokKeluar'
    ]);
    Route::get('/pdf-stok_keluar',[StokKeluarController::class,'allpdf'])->name('pdf-stok_keluar');
});


Route::group([
    'prefix' => 'ngawarung',
    'middleware' => ['auth', Akses::class]
], function () {
    Route::get('/',Kasir::class)->name('kasir');
});
