@extends('layouts.app')
@section('title', 'Detail Pembayaran ' . $order->order_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-credit-card text-primary"></i> Detail Pembayaran</h4>
        <div class="text-muted small">Kode Pesanan: <span class="fw-semibold text-dark">{{ $order->order_code }}</span></div>
    </div>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        {{-- Status & Countdown --}}
        <div class="card border shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted small">Status Pesanan</span>
                    <span class="badge bg-{{ $order->status_badge }} px-3 py-2">{{ $order->status_label }}</span>
                </div>

                @if($order->status === \App\Models\Order::STATUS_PENDING)
                    <div class="bg-light border rounded p-3 text-center mb-3">
                        <div class="text-muted small mb-1">Sisa Waktu Pembayaran (24 Jam)</div>
                        <div id="countdown-timer"
                             data-deadline="{{ $order->batas_bayar->timestamp * 1000 }}"
                             class="fs-2 fw-bold text-danger font-monospace">
                            --:--:--
                        </div>
                        <div class="text-muted small mt-1">
                            Batas akhir: {{ $order->batas_bayar->format('d M Y, H:i') }}
                        </div>
                    </div>

                    @if($order->latestPayment && $order->latestPayment->status === \App\Models\Payment::STATUS_REJECTED)
                        <div class="alert alert-danger small">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            Bukti pembayaran sebelumnya ditolak oleh admin. Silakan unggah ulang bukti transfer yang valid sebelum batas waktu berakhir.
                        </div>
                    @endif
                @elseif($order->status === \App\Models\Order::STATUS_WAITING_VERIFICATION)
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-hourglass-split me-1"></i>
                        Bukti pembayaran Anda sudah diterima dan sedang menunggu verifikasi admin.
                    </div>
                @elseif($order->status === \App\Models\Order::STATUS_CANCELLED)
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-x-octagon me-1"></i>
                        Pesanan ini telah dibatalkan karena melewati batas waktu pembayaran 24 jam. Stok produk telah dikembalikan.
                    </div>
                @elseif($order->shipment)
                    <div class="alert alert-secondary mb-0">
                        <i class="bi bi-truck me-1"></i>
                        Status pengiriman:
                        <strong>{{ \App\Models\Shipment::statusLabels()[$order->shipment->status] ?? $order->shipment->status }}</strong>
                        via <strong>{{ $order->shipment->courier }}</strong>.
                        @if($order->shipment->tracking_number)
                            No. Resi: <strong>{{ $order->shipment->tracking_number }}</strong>.
                        @endif
                        <a href="{{ route('pengiriman.status.index') }}" class="alert-link ms-1">Lihat pelacakan</a>
                    </div>
                @endif

                <hr>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Total yang Harus Dibayar</div>
                        <div class="fs-3 fw-bold text-primary">{{ formatRupiah($order->total_amount) }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tujuan Pembayaran ({{ $order->payment_method }})</div>
                        @if($order->bank_info)
                            <div class="fw-bold fs-5">{{ $order->bank_info['account_number'] }}</div>
                            <div class="small text-muted">a.n. {{ $order->bank_info['account_name'] }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Upload Bukti Transfer --}}
        @if($order->status === \App\Models\Order::STATUS_PENDING)
            <div class="card border shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-upload text-primary"></i> Unggah Bukti Transfer</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi.bayar', $order) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="proof_image" class="form-label">Foto / Screenshot Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" name="proof_image" id="proof_image"
                                   class="form-control @error('proof_image') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg" required>
                            <div class="form-text">Format JPG, JPEG, atau PNG (maksimal 2 MB).</div>
                            @error('proof_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send-check"></i> Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Preview Bukti Pembayaran Terakhir --}}
        @if($order->latestPayment)
            <div class="card border shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-image text-primary"></i> Bukti Pembayaran Terakhir</h6>
                    <span class="badge bg-light text-dark border text-uppercase">{{ $order->latestPayment->status }}</span>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $order->latestPayment->proof_image) }}"
                         alt="Bukti Pembayaran"
                         class="img-fluid rounded border" style="max-height: 360px;">
                </div>
            </div>
        @endif
    </div>

    {{-- Ringkasan Pesanan & Alamat --}}
    <div class="col-lg-5">
        <div class="card border shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bag text-primary"></i> Rincian Produk</h6>
            </div>
            <div class="card-body">
                @foreach($order->items as $item)
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <img src="{{ $item->produk->gambar_url ?? asset('images/placeholder.png') }}"
                             alt="{{ $item->product_name }}"
                             class="rounded border bg-light p-1"
                             style="width: 60px; height: 60px; object-fit: contain;">
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $item->product_name }}</div>
                            <div class="text-muted" style="font-size: .8rem;">{{ $item->variant_label }}</div>
                            <div class="text-muted" style="font-size: .8rem;">
                                {{ formatRupiah($item->price) }} &times; {{ $item->quantity }}
                            </div>
                        </div>
                        <div class="fw-bold small">{{ formatRupiah($item->subtotal) }}</div>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Subtotal</span>
                    <span>{{ formatRupiah($order->subtotal) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Ongkos Kirim</span>
                    <span>{{ formatRupiah($order->shipping_cost) }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span class="text-primary">{{ formatRupiah($order->total_amount) }}</span>
                </div>
            </div>
        </div>

        <div class="card border shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt text-primary"></i> Alamat Pengiriman</h6>
            </div>
            <div class="card-body small">
                <div class="fw-semibold mb-1">{{ $order->recipient_name }}
                    @if($order->recipient_phone)
                        ({{ $order->recipient_phone }})
                    @endif
                </div>
                <div class="text-secondary mb-1">{{ $order->shipping_address }}</div>
                <div class="text-muted">{{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($order->status === \App\Models\Order::STATUS_PENDING)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('countdown-timer');
    if (!el) return;

    const deadline = parseInt(el.dataset.deadline, 10);

    function updateCountdown() {
        const diff = deadline - Date.now();
        if (diff <= 0) {
            el.textContent = '00:00:00';
            window.location.reload();
            return;
        }

        const totalSeconds = Math.floor(diff / 1000);
        const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
        const seconds = String(totalSeconds % 60).padStart(2, '0');

        el.textContent = `${hours}:${minutes}:${seconds}`;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
});
</script>
@endif
@endpush
