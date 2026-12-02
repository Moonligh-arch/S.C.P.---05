<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use App\Models\StockTransaction;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $variantId = $request->input('product_variant_id', $request->input('varian'));
        if (! $variantId) {
            return redirect()->route('katalog.index')
                ->with('gagal', 'Pilih varian produk terlebih dahulu sebelum checkout.');
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $varian = VarianProduk::with('produk.merek')->findOrFail($variantId);

        if ($varian->stok <= 0) {
            return redirect()->route('katalog.show', $varian->produk_id)
                ->with('gagal', 'Stok varian produk ini sedang habis dan tidak dapat di-checkout.');
        }

        if ($varian->stok < $quantity) {
            return redirect()->route('katalog.show', $varian->produk_id)
                ->with('gagal', 'Stok varian tidak mencukupi untuk jumlah yang diminta.');
        }

        $user = Auth::user();
        $bankAccounts = Order::bankAccounts();
        $shippingMethods = ShippingMethod::where('is_active', true)
            ->orderBy('service_name')
            ->get();
        $subtotal = $varian->harga * $quantity;
        $selectedShippingMethodId = old('shipping_method_id', $shippingMethods->first()?->id);
        $selectedShippingMethod = $shippingMethods->firstWhere('id', $selectedShippingMethodId);
        $shippingCost = $selectedShippingMethod?->shipping_cost ?? 0;
        $total = $subtotal + $shippingCost;

        return view('checkout.create', compact(
            'varian',
            'quantity',
            'user',
            'bankAccounts',
            'shippingMethods',
            'selectedShippingMethodId',
            'subtotal',
            'shippingCost',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|integer|exists:varian_produk,id',
            'quantity' => 'required|integer|min:1',
            'shipping_method_id' => [
                'required',
                'integer',
                Rule::exists('shipping_methods', 'id')->where('is_active', true),
            ],
            'payment_method' => ['required', Rule::in(array_keys(Order::bankAccounts()))],
        ], [
            'shipping_method_id.required' => 'Pilih layanan pengiriman terlebih dahulu.',
            'shipping_method_id.exists' => 'Layanan pengiriman tidak tersedia.',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        $user = Auth::user();
        if (! $user->punyaAlamatLengkap()) {
            return back()->with('gagal', 'Lengkapi alamat pengiriman di halaman Profil terlebih dahulu.');
        }

        $quantity = (int) $request->quantity;

        try {
            $order = DB::transaction(function () use ($request, $user, $quantity) {
                $varian = VarianProduk::with('produk')
                    ->where('id', $request->product_variant_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($varian->stok < $quantity) {
                    throw new RuntimeException('Stok varian "' . $varian->label . '" tidak mencukupi (tersisa ' . $varian->stok . ').');
                }

                $shippingMethod = ShippingMethod::whereKey($request->shipping_method_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $shippingMethod) {
                    throw new RuntimeException('Layanan pengiriman yang dipilih sudah tidak tersedia. Silakan pilih layanan lain.');
                }

                $subtotal = $varian->harga * $quantity;
                $shippingCost = (float) $shippingMethod->shipping_cost;
                $totalAmount = $subtotal + $shippingCost;

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_code' => 'ORD-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                    'status' => Order::STATUS_PENDING,
                    'payment_method' => $request->payment_method,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'shipping_method_id' => $shippingMethod->id,
                    'shipping_service' => $shippingMethod->service_name,
                    'total_amount' => $totalAmount,
                    'recipient_name' => $user->name,
                    'recipient_phone' => $user->telepon,
                    'shipping_address' => $user->alamat_pengiriman,
                    'shipping_city' => $user->kota,
                    'shipping_province' => $user->provinsi,
                    'shipping_postal_code' => $user->kode_pos,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'varian_produk_id' => $varian->id,
                    'produk_id' => $varian->produk_id,
                    'product_name' => $varian->produk->nama,
                    'variant_label' => $varian->label,
                    'price' => $varian->harga,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ]);

                $varian->decrement('stok', $quantity);

                StockTransaction::create([
                    'varian_produk_id' => $varian->id,
                    'order_id' => $order->id,
                    'type' => StockTransaction::TYPE_OUT,
                    'quantity' => $quantity,
                    'notes' => 'Pesanan dibuat (' . $order->order_code . ')',
                ]);

                return $order;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->with('gagal', $e->getMessage());
        }

        return redirect()->route('transaksi.show', $order)
            ->with('sukses', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran sebelum batas waktu 24 jam berakhir.');
    }
}
