@extends('layouts.app')
@section('title', 'Kelola Pesanan Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-receipt-cutoff text-primary"></i> Kelola Pesanan Masuk</h4>
    <span class="text-muted small">Total: {{ $orders->total() }} pesanan</span>
</div>

{{-- Filter Status --}}
<ul class="nav nav-pills mb-4 flex-wrap gap-2">
    <li class="nav-item">
        <a class="nav-link {{ !$statusFilter ? 'active' : 'bg-white border text-dark' }}"
           href="{{ route('admin.orders.index') }}">
            Semua
        </a>
    </li>
    @foreach(\App\Models\Order::statusLabels() as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $statusFilter === $key ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route('admin.orders.index', ['status' => $key]) }}">
                {{ $label }}
            </a>
        </li>
    @endforeach
</ul>

<div class="card border shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Pesanan</th>
                    <th>Pembeli & Alamat</th>
                    <th>Produk</th>
                    <th>Total & Bank</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>
                            <div class="fw-bold small">{{ $order->order_code }}</div>
                            <div class="text-muted" style="font-size: .78rem;">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold small">{{ $order->recipient_name }}</div>
                            <div class="text-muted" style="font-size: .78rem;">
                                {{ $order->user->email ?? '-' }} &bull; {{ $order->recipient_phone ?? '-' }}
                            </div>
                            <div class="text-secondary" style="font-size: .78rem; max-width: 240px;">
                                {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
                            </div>
                        </td>
                        <td>
                            @foreach($order->items as $item)
                                <div class="small">
                                    <span class="fw-semibold">{{ $item->product_name }}</span>
                                    <div class="text-muted" style="font-size: .78rem;">
                                        {{ $item->variant_label }} (&times;{{ $item->quantity }})
                                    </div>
                                </div>
                            @endforeach
                        </td>
                        <td>
                            <div class="fw-bold text-primary small">{{ formatRupiah($order->total_amount) }}</div>
                            <div class="text-muted" style="font-size: .78rem;">Transfer {{ $order->payment_method }}</div>
                            @if($order->latestPayment)
                                <button type="button" class="btn btn-outline-secondary btn-sm mt-1 py-0 px-2"
                                        style="font-size: .75rem;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#proofModal-{{ $order->id }}">
                                    <i class="bi bi-image"></i> Lihat Bukti
                                </button>

                                {{-- Modal Bukti Pembayaran --}}
                                <div class="modal fade" id="proofModal-{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Bukti Bayar - {{ $order->order_code }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img src="{{ asset('storage/' . $order->latestPayment->proof_image) }}"
                                                     alt="Bukti Pembayaran"
                                                     class="img-fluid rounded border">
                                                <div class="text-muted small mt-2">
                                                    Diunggah: {{ $order->latestPayment->created_at->format('d M Y, H:i') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span>
                            @if($order->shipment)
                                <div class="text-muted mt-1" style="font-size: .75rem;">
                                    {{ $order->shipment->courier }}: {{ $order->shipment->tracking_number }}
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($order->status === \App\Models\Order::STATUS_WAITING_VERIFICATION)
                                <div class="d-flex justify-content-end gap-1 flex-wrap">
                                    <form action="{{ route('admin.orders.verify', $order) }}" method="POST"
                                          onsubmit="return confirm('Verifikasi pembayaran pesanan ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bi bi-check-lg"></i> Verifikasi Pembayaran
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.orders.reject', $order) }}" method="POST"
                                          onsubmit="return confirm('Tolak bukti pembayaran ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            @elseif($order->status === \App\Models\Order::STATUS_PAID)
                                <button type="button" class="btn btn-primary btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#shipModal-{{ $order->id }}">
                                    <i class="bi bi-truck"></i> Input Resi
                                </button>

                                {{-- Modal Input Kurir & Resi --}}
                                <div class="modal fade text-start" id="shipModal-{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.orders.ship', $order) }}" method="POST" class="modal-content">
                                            @csrf
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Kirim Pesanan {{ $order->order_code }}</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Kurir Pengiriman <span class="text-danger">*</span></label>
                                                    <input type="text" name="courier" class="form-control"
                                                           placeholder="Contoh: JNE, J&T, SiCepat" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Nomor Resi <span class="text-danger">*</span></label>
                                                    <input type="text" name="tracking_number" class="form-control"
                                                           placeholder="Masukkan nomor resi pengiriman" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan & Kirim</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-5 d-block mb-2"></i>
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
