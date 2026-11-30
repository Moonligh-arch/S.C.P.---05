<?php

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// === Route Pembeli (wajib login) ===
Route::middleware('auth')->group(function () {
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Riwayat & Detail Transaksi Pembeli
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{order}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{order}/bayar', [TransaksiController::class, 'uploadBukti'])->name('transaksi.bayar');
    Route::post('/transaksi/{order}/terima', [TransaksiController::class, 'terima'])->name('transaksi.terima');
    Route::post('/transaksi/{order}/ulasan', [TransaksiController::class, 'simpanUlasan'])->name('transaksi.ulasan');
});

// === Route Admin Kelola Pesanan (wajib login + role admin) ===
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/verify', [AdminOrderController::class, 'verify'])->name('orders.verify');
    Route::post('/orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/ship', [AdminOrderController::class, 'ship'])->name('orders.ship');
});
