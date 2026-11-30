@extends('layouts.app')
@section('title', 'Status Pengiriman Kurir')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1"><i class="bi bi-truck text-primary"></i> Pengiriman yang Ditugaskan</h4>
    <div class="text-muted small">Perbarui tahap dan lokasi paket sesuai perjalanan sebenarnya.</div>
</div>

@forelse($shipments as $shipment)
    <div class="card border shadow-sm mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="fw-bold">{{ $shipment->order->order_code }}</span>
                <span class="text-muted small ms-2">{{ $shipment->tracking_number }}</span>
            </div>
            <span class="badge bg-{{ $shipment->status === \App\Models\Shipment::STATUS_DELIVERED ? 'success' : 'primary' }}">
                {{ \App\Models\Shipment::statusLabels()[$shipment->status] ?? $shipment->status }}
            </span>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="fw-semibold">{{ $shipment->order->recipient_name }}</div>
                    <div class="small">{{ $shipment->order->recipient_phone ?? '-' }}</div>
                    <div class="small text-muted mt-2">
                        {{ $shipment->order->shipping_address }},
                        {{ $shipment->order->shipping_city }},
                        {{ $shipment->order->shipping_province }}
                        {{ $shipment->order->shipping_postal_code }}
                    </div>
                    <div class="small text-muted mt-2">{{ $shipment->courier }}</div>
                </div>
                <div class="col-lg-4">
                    <div class="fw-semibold small mb-2">Riwayat pelacakan</div>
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
                </div>
                <div class="col-lg-3">
                    @if($shipment->canCourierUpdate())
                        <form action="{{ route('kurir.pengiriman.status', $shipment) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold" for="status-{{ $shipment->id }}">Status pengiriman</label>
                                <select id="status-{{ $shipment->id }}" name="status" class="form-select form-select-sm" required>
                                    <option value="" selected disabled>Pilih sesuai kondisi paket</option>
                                    @foreach(\App\Models\Shipment::courierStatusLabels() as $status => $label)
                                        <option value="{{ $status }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold" for="location-{{ $shipment->id }}">Lokasi paket</label>
                                <input id="location-{{ $shipment->id }}" name="location" type="text"
                                       class="form-control form-control-sm" maxlength="255" required
                                       placeholder="Contoh: Gudang sortir Jember">
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold" for="description-{{ $shipment->id }}">Catatan</label>
                                <textarea id="description-{{ $shipment->id }}" name="description"
                                          class="form-control form-control-sm" rows="2" maxlength="500"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Status</button>
                        </form>
                    @else
                        <div class="alert alert-success small mb-0">Pengiriman telah selesai.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card border shadow-sm">
        <div class="card-body text-center py-5 text-muted">Belum ada pengiriman yang ditugaskan kepada Anda.</div>
    </div>
@endforelse

<div class="mt-4">{{ $shipments->links() }}</div>
@endsection
