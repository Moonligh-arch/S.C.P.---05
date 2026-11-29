<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Auto-cancel pesanan pending milik user yang sudah lewat 24 jam
        Order::where('user_id', Auth::id())
            ->where('status', Order::STATUS_PENDING)
            ->where('created_at', '<=', now()->subHours(24))
            ->get()
            ->each
            ->cekDanBatalkanJikaKedaluwarsa();

        $statusFilter = $request->input('status');
        $validStatuses = array_keys(Order::statusLabels());

        $query = Order::with(['items.produk', 'shipment', 'latestPayment'])
            ->where('user_id', Auth::id())
            ->latest();

        if ($statusFilter && in_array($statusFilter, $validStatuses, true)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->paginate(10)->withQueryString();
        $ulasanProdukIds = Ulasan::where('user_id', Auth::id())
            ->pluck('produk_id')
            ->toArray();

        return view('transaksi.index', compact('orders', 'statusFilter', 'ulasanProdukIds'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->cekDanBatalkanJikaKedaluwarsa();
        $order->load(['items.produk', 'latestPayment', 'shipment']);

        return view('transaksi.show', compact('order'));
    }

    public function uploadBukti(Request $request, Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->cekDanBatalkanJikaKedaluwarsa()) {
            return redirect()->route('transaksi.show', $order)
                ->with('gagal', 'Waktu pembayaran 24 jam telah habis. Pesanan dibatalkan secara otomatis.');
        }

        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('gagal', 'Pesanan ini tidak sedang menunggu pembayaran.');
        }

        $request->validate([
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'proof_image.required' => 'Unggah gambar bukti transfer terlebih dahulu.',
            'proof_image.image' => 'File bukti transfer harus berupa gambar.',
            'proof_image.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'proof_image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $request->file('proof_image')->store('payments', 'public');

        DB::transaction(function () use ($order, $path) {
            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $order->payment_method,
                'amount' => $order->total_amount,
                'proof_image' => $path,
                'status' => Payment::STATUS_PENDING,
            ]);

            $order->update(['status' => Order::STATUS_WAITING_VERIFICATION]);
        });

        return redirect()->route('transaksi.show', $order)
            ->with('sukses', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function terima(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->status !== Order::STATUS_SHIPPED) {
            return back()->with('gagal', 'Hanya pesanan yang sedang dikirim yang dapat diselesaikan.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => Order::STATUS_COMPLETED]);

            if ($order->shipment) {
                $order->shipment->update(['delivered_at' => now()]);
            }
        });

        return back()->with('sukses', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
    }

    public function simpanUlasan(Request $request, Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->status !== Order::STATUS_COMPLETED) {
            return back()->with('gagal', 'Anda hanya dapat memberi rating setelah pesanan selesai.');
        }

        $request->validate([
            'produk_id' => 'required|integer|exists:produk,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
        ]);

        $produkDalamPesanan = $order->items()->where('produk_id', $request->produk_id)->exists();
        if (! $produkDalamPesanan) {
            return back()->with('gagal', 'Produk tidak ditemukan dalam pesanan ini.');
        }

        Ulasan::updateOrCreate(
            [
                'produk_id' => $request->produk_id,
                'user_id' => Auth::id(),
            ],
            [
                'rating' => (int) $request->rating,
                'komentar' => $request->komentar,
            ]
        );

        return back()->with('sukses', 'Ulasan dan rating Anda berhasil disimpan!');
    }
}
