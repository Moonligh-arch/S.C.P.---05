<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentTrackingEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengirimanController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'shipment.courierUser', 'shipment.trackingEvents.updatedBy'])
            ->where(function ($query) {
                $query->where('status', Order::STATUS_PAID)
                    ->orWhereHas('shipment');
            })
            ->latest()
            ->paginate(12);
        $couriers = User::where('role', User::ROLE_KURIR)->orderBy('name')->get();

        return view('admin.pengiriman.index', compact('orders', 'couriers'));
    }

    public function pack(Order $order)
    {
        $packed = DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PAID || $lockedOrder->shipment()->exists()) {
                return false;
            }

            $shipment = Shipment::create([
                'order_id' => $lockedOrder->id,
                'courier' => $lockedOrder->shipping_service ?? 'Pengiriman',
                'status' => Shipment::STATUS_PACKED,
            ]);

            ShipmentTrackingEvent::create([
                'shipment_id' => $shipment->id,
                'updated_by_user_id' => Auth::id(),
                'status' => Shipment::STATUS_PACKED,
                'description' => 'Pesanan mulai dipacking oleh admin.',
            ]);

            return true;
        });

        if (! $packed) {
            return back()->with('gagal', 'Pesanan ini tidak dapat mulai dipacking.');
        }

        return back()->with('sukses', 'Pesanan berhasil ditandai sedang dipacking.');
    }

    public function handoff(Request $request, Order $order)
    {
        $data = $request->validate([
            'courier_user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_KURIR),
            ],
            'tracking_number' => ['required', 'string', 'max:100'],
        ], [
            'courier_user_id.required' => 'Pilih akun kurir yang akan menerima paket.',
            'courier_user_id.exists' => 'Akun kurir tidak valid.',
            'tracking_number.required' => 'Nomor resi wajib diisi.',
        ]);

        $handedOff = DB::transaction(function () use ($data, $order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $shipment = Shipment::where('order_id', $lockedOrder->id)->lockForUpdate()->first();

            if (
                $lockedOrder->status !== Order::STATUS_PAID
                || ! $shipment
                || $shipment->status !== Shipment::STATUS_PACKED
            ) {
                return false;
            }

            $shipment->update([
                'courier_user_id' => $data['courier_user_id'],
                'tracking_number' => $data['tracking_number'],
                'status' => Shipment::STATUS_HANDED_TO_COURIER,
                'shipped_at' => now(),
            ]);

            ShipmentTrackingEvent::create([
                'shipment_id' => $shipment->id,
                'updated_by_user_id' => Auth::id(),
                'status' => Shipment::STATUS_HANDED_TO_COURIER,
                'description' => 'Paket diserahkan kepada jasa kurir.',
            ]);

            $lockedOrder->update(['status' => Order::STATUS_SHIPPED]);

            return true;
        });

        if (! $handedOff) {
            return back()->with('gagal', 'Paket hanya dapat diserahkan setelah selesai dipacking.');
        }

        return back()->with('sukses', 'Paket berhasil diserahkan kepada kurir.');
    }
}
