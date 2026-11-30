<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\MetodePengirimanController;
use App\Http\Controllers\Admin\PengirimanController as AdminPengirimanController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Kurir\PengirimanController as KurirPengirimanController;
use App\Http\Controllers\StatusPengirimanController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// === Route Pembeli (wajib login) ===
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/status-pengiriman', [StatusPengirimanController::class, 'index'])
        ->name('pengiriman.status.index');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Riwayat & Detail Transaksi Pembeli
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{order}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{order}/bayar', [TransaksiController::class, 'uploadBukti'])->name('transaksi.bayar');
    Route::post('/transaksi/{order}/ulasan', [TransaksiController::class, 'simpanUlasan'])->name('transaksi.ulasan');
});

// === Route Admin Kelola Pesanan (wajib login + role admin) ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('metode-pengiriman', MetodePengirimanController::class)
        ->except(['show'])
        ->parameters(['metode-pengiriman' => 'shippingMethod']);

    Route::get('/pengiriman', [AdminPengirimanController::class, 'index'])->name('pengiriman.index');
    Route::post('/pengiriman/{order}/packing', [AdminPengirimanController::class, 'pack'])->name('pengiriman.packing');
    Route::post('/pengiriman/{order}/handoff', [AdminPengirimanController::class, 'handoff'])->name('pengiriman.handoff');

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/verify', [AdminOrderController::class, 'verify'])->name('orders.verify');
    Route::post('/orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
});

Route::middleware(['auth', 'role:kurir'])->prefix('kurir')->name('kurir.')->group(function () {
    Route::get('/pengiriman', [KurirPengirimanController::class, 'index'])->name('pengiriman.index');
    Route::post('/pengiriman/{shipment}/status', [KurirPengirimanController::class, 'updateStatus'])
        ->name('pengiriman.status');
});
