<?php

namespace App\Http\Controllers\Kurir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentTrackingEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PengirimanController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['order.user', 'trackingEvents.updatedBy'])
            ->where('courier_user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('kurir.pengiriman.index', compact('shipments'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        abort_if($shipment->courier_user_id !== Auth::id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Shipment::courierStatusLabels()))],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Pilih status pengiriman.',
            'status.in' => 'Status pengiriman tidak valid.',
            'location.required' => 'Lokasi paket wajib diisi.',
        ]);

        $updated = DB::transaction(function () use ($data, $shipment) {
            $lockedShipment = Shipment::whereKey($shipment->id)->lockForUpdate()->firstOrFail();

            if (
                $lockedShipment->courier_user_id !== Auth::id()
                || ! $lockedShipment->canCourierUpdate()
            ) {
                return false;
            }

            $lockedShipment->update([
                'status' => $data['status'],
                'delivered_at' => $data['status'] === Shipment::STATUS_DELIVERED
                    ? now()
                    : $lockedShipment->delivered_at,
            ]);

            ShipmentTrackingEvent::create([
                'shipment_id' => $lockedShipment->id,
                'updated_by_user_id' => Auth::id(),
                'status' => $data['status'],
                'location' => $data['location'],
                'description' => filled($data['description'] ?? null)
                    ? $data['description']
                    : Shipment::statusLabels()[$data['status']],
            ]);

            if ($data['status'] === Shipment::STATUS_DELIVERED) {
                $lockedShipment->order()->update(['status' => Order::STATUS_COMPLETED]);
            }

            return true;
        });

        if (! $updated) {
            return back()->with('gagal', 'Status pengiriman tidak dapat diperbarui pada tahap ini.');
        }

        return back()->with('sukses', 'Status pengiriman berhasil diperbarui.');
    }
}
