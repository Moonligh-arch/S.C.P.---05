<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class StatusPengirimanController extends Controller
{
    public function index()
    {
        $orders = Order::with(['shipment.courierUser', 'shipment.trackingEvents.updatedBy'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pengiriman.status-pembeli', compact('orders'));
    }
}
