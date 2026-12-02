<?php

use App\Http\Controllers\Admin\MerekController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\SpesifikasiController;
use App\Http\Controllers\Admin\VarianProdukController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{produk}', [KatalogController::class, 'show'])->name('katalog.show');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('merek', MerekController::class)->except(['show']);

    Route::resource('produk', ProdukController::class);

    Route::resource('produk.varian', VarianProdukController::class)->shallow()->except(['show']);

    Route::get('produk/{produk}/spesifikasi/create', [SpesifikasiController::class, 'create'])
         ->name('spesifikasi.create');
    Route::post('produk/{produk}/spesifikasi', [SpesifikasiController::class, 'store'])
         ->name('spesifikasi.store');
    Route::get('spesifikasi/{spesifikasi}/edit', [SpesifikasiController::class, 'edit'])
         ->name('spesifikasi.edit');
    Route::put('spesifikasi/{spesifikasi}', [SpesifikasiController::class, 'update'])
         ->name('spesifikasi.update');
    Route::delete('spesifikasi/{spesifikasi}', [SpesifikasiController::class, 'destroy'])
         ->name('spesifikasi.destroy');
});

