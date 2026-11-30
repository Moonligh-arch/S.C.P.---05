@extends('layouts.app')
@section('title', 'Status Pengiriman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-truck text-primary"></i> Status Pengiriman</h4>
        <div class="text-muted small">Admin hanya dapat mengatur tahap packing dan penyerahan ke jasa kurir.</div>
    </div>
</div>

@if($couriers->isEmpty())
    <div class="alert alert-warning">
        Belum ada akun kurir. Jalankan seeder <code>CourierSeeder</code> untuk menambahkan akun uji.
    </div>
@endif

@forelse($orders as $order)
    @php($shipment = $order->shipment)
    <div class="card border shadow-sm mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="fw-bold">{{ $order->order_code }}</span>
                <span class="text-muted small ms-2">{{ $order->recipient_name }}</span>
            </div>
            @if($shipment)
                <span class="badge bg-secondary">
                    {{ \App\Models\Shipment::statusLabels()[$shipment->status] ?? $shipment->status }}
                </span>
            @else
                <span class="badge bg-primary">Menunggu dipacking</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="small text-muted">Layanan</div>
                    <div class="fw-semibold">{{ $order->shipping_service ?? '-' }}</div>
                    <div class="small text-muted mt-2">Alamat penerima</div>
                    <div class="small">
                        {{ $order->shipping_address }}, {{ $order->shipping_city }},
                        {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                    </div>
                    @if($shipment?->tracking_number)
                        <div class="small mt-2">No. resi: <strong>{{ $shipment->tracking_number }}</strong></div>
                    @endif
                    @if($shipment?->courierUser)
                        <div class="small">Kurir: {{ $shipment->courierUser->name }}</div>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="fw-semibold small mb-2">Riwayat pelacakan</div>
                    @if($shipment && $shipment->trackingEvents->isNotEmpty())
                        <ul class="list-unstyled mb-0">
                            @foreach($shipment->trackingEvents as $event)
                                <li class="border-start border-2 ps-3 pb-3">
                                    <div class="fw-semibold small">
                                        {{ \App\Models\Shipment::statusLabels()[$event->status] ?? $event->status }}
                                    </div>
                                    @if($event->location)<div class="small">{{ $event->location }}</div>@endif
                                    @if($event->description)<div class="small text-muted">{{ $event->description }}</div>@endif
                                    <div class="text-muted" style="font-size: .75rem;">
                                        {{ $event->created_at->format('d M Y, H:i') }}
                                        @if($event->updatedBy) · {{ $event->updatedBy->name }} @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="small text-muted">Belum ada riwayat.</div>
                    @endif
                </div>
                <div class="col-lg-3">
                    @if($order->status === \App\Models\Order::STATUS_PAID && ! $shipment)
                        <form action="{{ route('admin.pengiriman.packing', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-box-seam"></i> Mulai Packing
                            </button>
                        </form>
                    @elseif($order->status === \App\Models\Order::STATUS_PAID && $shipment?->status === \App\Models\Shipment::STATUS_PACKED)
                        @if($couriers->isNotEmpty())
                            <form action="{{ route('admin.pengiriman.handoff', $order) }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold" for="courier-{{ $order->id }}">Tugaskan kurir</label>
                                    <select id="courier-{{ $order->id }}" name="courier_user_id" class="form-select form-select-sm" required>
                                        <option value="">Pilih akun kurir</option>
                                        @foreach($couriers as $courier)
                                            <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold" for="tracking-{{ $order->id }}">Nomor resi</label>
                                    <input id="tracking-{{ $order->id }}" name="tracking_number" type="text"
                                           class="form-control form-control-sm" maxlength="100" required>
                                </div>
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-box-arrow-up-right"></i> Serahkan ke Kurir
                                </button>
                            </form>
                        @else
                            <div class="small text-muted">Tambahkan akun kurir untuk menyerahkan paket.</div>
                        @endif
                    @elseif($shipment && $shipment->status !== \App\Models\Shipment::STATUS_PACKED)
                        <div class="small text-muted">Tahap berikutnya hanya dapat diperbarui oleh kurir yang ditugaskan.</div>
                    @else
                        <div class="small text-muted">Pesanan belum siap diproses untuk pengiriman.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card border shadow-sm">
        <div class="card-body text-center py-5 text-muted">Belum ada pesanan yang siap diproses atau dilacak.</div>
    </div>
@endforelse

<div class="mt-4">{{ $orders->links() }}</div>
@endsection
