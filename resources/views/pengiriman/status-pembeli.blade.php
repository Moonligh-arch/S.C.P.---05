@extends('layouts.app')
@section('title', 'Status Pengiriman')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1"><i class="bi bi-truck text-primary"></i> Status Pengiriman</h4>
    <div class="text-muted small">Pantau proses pengiriman pesanan Anda.</div>
</div>

@forelse($orders as $order)
    @php($shipment = $order->shipment)
    <div class="card border shadow-sm mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="fw-bold">{{ $order->order_code }}</span>
                <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <span class="badge bg-{{ $shipment ? 'primary' : $order->status_badge }}">
                @if($shipment)
                    {{ \App\Models\Shipment::statusLabels()[$shipment->status] ?? $shipment->status }}
                @elseif($order->status === \App\Models\Order::STATUS_PAID)
                    Menunggu dipacking
                @else
                    {{ $order->status_label }}
                @endif
            </span>
        </div>
        <div class="card-body">
            @if($shipment)
                <div class="d-flex flex-wrap gap-3 small mb-3">
                    <span>Layanan: <strong>{{ $order->shipping_service ?? $shipment->courier }}</strong></span>
                    @if($shipment->tracking_number)
                        <span>No. resi: <strong>{{ $shipment->tracking_number }}</strong></span>
                    @endif
                    @if($shipment->courierUser)
                        <span>Kurir: <strong>{{ $shipment->courierUser->name }}</strong></span>
                    @endif
                </div>
                <div class="small text-muted mb-3">
                    {{ $order->shipping_address }}, {{ $order->shipping_city }},
                    {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                </div>
                @if($shipment->trackingEvents->isNotEmpty())
                    <ul class="list-unstyled mb-0">
                        @foreach($shipment->trackingEvents as $event)
                            <li class="border-start border-2 ps-3 pb-3">
                                <div class="fw-semibold small">
                                    {{ \App\Models\Shipment::statusLabels()[$event->status] ?? $event->status }}
                                </div>
                                @if($event->location)<div class="small">{{ $event->location }}</div>@endif
                                @if($event->description)<div class="small text-muted">{{ $event->description }}</div>@endif
                                <div class="text-muted" style="font-size: .75rem;">{{ $event->created_at->format('d M Y, H:i') }}</div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="small text-muted">Riwayat pelacakan belum tersedia.</div>
                @endif
            @else
                <div class="small text-muted">
                    Pilihan: {{ $order->shipping_service ?? 'Belum dipilih' }}.
                    Ongkos kirim: {{ formatRupiah($order->shipping_cost) }}.
                    Detail pelacakan akan muncul setelah pesanan mulai diproses.
                </div>
            @endif
            <a href="{{ route('transaksi.show', $order) }}" class="btn btn-outline-secondary btn-sm mt-3">Detail Pesanan</a>
        </div>
    </div>
@empty
    <div class="card border shadow-sm">
        <div class="card-body text-center py-5 text-muted">Anda belum memiliki pesanan.</div>
    </div>
@endforelse

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
