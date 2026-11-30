<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan pesanan pending yang kedaluwarsa otomatis dibatalkan
        Order::where('status', Order::STATUS_PENDING)
            ->where('created_at', '<=', now()->subHours(24))
            ->get()
            ->each
            ->cekDanBatalkanJikaKedaluwarsa();

        $statusFilter = $request->input('status');
        $validStatuses = array_keys(Order::statusLabels());

        $query = Order::with(['user', 'items.produk', 'latestPayment', 'shipment'])
            ->latest();

        if ($statusFilter && in_array($statusFilter, $validStatuses, true)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders.index', compact('orders', 'statusFilter'));
    }

    public function verify(Order $order)
    {
        if ($order->status !== Order::STATUS_WAITING_VERIFICATION) {
            return back()->with('gagal', 'Pesanan ini tidak berada dalam status menunggu verifikasi.');
        }

        DB::transaction(function () use ($order) {
            $payment = $order->latestPayment;
            if ($payment) {
                $payment->update([
                    'status' => Payment::STATUS_VERIFIED,
                    'verified_at' => now(),
                ]);
            }

            $order->update(['status' => Order::STATUS_PAID]);
        });

        return back()->with('sukses', 'Pembayaran pesanan ' . $order->order_code . ' berhasil diverifikasi.');
    }

    public function reject(Order $order)
    {
        if ($order->status !== Order::STATUS_WAITING_VERIFICATION) {
            return back()->with('gagal', 'Pesanan ini tidak berada dalam status menunggu verifikasi.');
        }

        DB::transaction(function () use ($order) {
            $payment = $order->latestPayment;
            if ($payment) {
                $payment->update(['status' => Payment::STATUS_REJECTED]);
            }

            $order->update(['status' => Order::STATUS_PENDING]);
        });

        return back()->with('sukses', 'Bukti pembayaran ditolak. Status pesanan dikembalikan ke Belum Bayar.');
    }

    public function ship(Request $request, Order $order)
    {
        if ($order->status !== Order::STATUS_PAID) {
            return back()->with('gagal', 'Hanya pesanan yang sudah dibayar (Diproses) yang dapat dikirim.');
        }

        $request->validate([
            'courier' => 'required|string|max:100',
            'tracking_number' => 'required|string|max:100',
        ], [
            'courier.required' => 'Nama kurir wajib diisi.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $order) {
            Shipment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'courier' => $request->courier,
                    'tracking_number' => $request->tracking_number,
                    'shipped_at' => now(),
                ]
            );

            $order->update(['status' => Order::STATUS_SHIPPED]);
        });

        return back()->with('sukses', 'Resi pengiriman untuk pesanan ' . $order->order_code . ' berhasil disimpan.');
    }
}
