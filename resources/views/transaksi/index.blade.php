@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bag-check text-primary"></i> Riwayat Transaksi Saya</h4>
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-grid"></i> Belanja Lagi
    </a>
</div>

{{-- Tab Filter Status --}}
<ul class="nav nav-pills mb-4 flex-wrap gap-2">
    <li class="nav-item">
        <a class="nav-link {{ !$statusFilter ? 'active' : 'bg-white border text-dark' }}"
           href="{{ route('transaksi.index') }}">
            Semua
        </a>
    </li>
    @foreach(\App\Models\Order::statusLabels() as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $statusFilter === $key ? 'active' : 'bg-white border text-dark' }}"
               href="{{ route('transaksi.index', ['status' => $key]) }}">
                {{ $label }}
            </a>
        </li>
    @endforeach
</ul>

@forelse($orders as $order)
    <div class="card border shadow-sm mb-3">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span class="fw-bold">{{ $order->order_code }}</span>
                <span class="text-muted small">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <span class="badge bg-{{ $order->status_badge }} px-3 py-2">{{ $order->status_label }}</span>
        </div>

        <div class="card-body">
            @foreach($order->items as $item)
                <div class="d-flex flex-wrap align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-3 border-bottom' : '' }}">
                    <img src="{{ $item->produk->gambar_url ?? asset('images/placeholder.png') }}"
                         alt="{{ $item->product_name }}"
                         class="rounded border bg-light p-1"
                         style="width: 68px; height: 68px; object-fit: contain;">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $item->product_name }}</div>
                        <div class="small text-muted">{{ $item->variant_label }} &bull; {{ $item->quantity }} unit</div>
                        <div class="small text-primary fw-semibold">{{ formatRupiah($item->subtotal) }}</div>
                    </div>

                    @if($order->status === \App\Models\Order::STATUS_COMPLETED)
                        @if(in_array($item->produk_id, $ulasanProdukIds, true))
                            <span class="badge bg-light text-success border">
                                <i class="bi bi-star-fill text-warning"></i> Sudah Diulas
                            </span>
                        @else
                            <button type="button" class="btn btn-outline-primary btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#ratingModal-{{ $order->id }}-{{ $item->produk_id }}">
                                <i class="bi bi-star"></i> Beri Rating
                            </button>

                            {{-- Modal Beri Rating --}}
                            <div class="modal fade" id="ratingModal-{{ $order->id }}-{{ $item->produk_id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('transaksi.ulasan', $order) }}" method="POST" class="modal-content">
                                        @csrf
                                        <input type="hidden" name="produk_id" value="{{ $item->produk_id }}">
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Beri Rating: {{ $item->product_name }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Rating Bintang (1–5) <span class="text-danger">*</span></label>
                                                <select name="rating" class="form-select" required>
                                                    <option value="5" selected>★★★★★ (5 - Sangat Bagus)</option>
                                                    <option value="4">★★★★☆ (4 - Bagus)</option>
                                                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                                                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                                    <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                                                </select>
                                            </div>
                                            <div class="mb-0">
                                                <label class="form-label fw-semibold">Komentar Ulasan</label>
                                                <textarea name="komentar" rows="3" class="form-control"
                                                          placeholder="Bagikan pengalaman Anda menggunakan produk ini..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach

            @if($order->shipment)
                <div class="mt-3 p-3 bg-light rounded border small d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <i class="bi bi-truck text-primary me-1"></i>
                        {{ \App\Models\Shipment::statusLabels()[$order->shipment->status] ?? $order->shipment->status }}
                        via <strong>{{ $order->shipment->courier }}</strong>
                        @if($order->shipment->tracking_number)
                            &bull; No. Resi: <strong>{{ $order->shipment->tracking_number }}</strong>
                        @endif
                    </div>
                    <a href="{{ route('pengiriman.status.index') }}" class="btn btn-outline-primary btn-sm">Lacak Pengiriman</a>
                </div>
            @endif
        </div>

        <div class="card-footer bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="text-muted small">Total Pembayaran:</span>
                <span class="fw-bold text-primary fs-5 ms-1">{{ formatRupiah($order->total_amount) }}</span>
                <span class="text-muted small ms-2">({{ $order->payment_method }})</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if($order->status === \App\Models\Order::STATUS_PENDING)
                    <span class="text-danger small me-2">
                        <i class="bi bi-clock"></i>
                        Sisa waktu: {{ now()->diffForHumans($order->batas_bayar, ['parts' => 2, 'syntax' => \Carbon\CarbonInterface::DIFF_ABSOLUTE]) }}
                    </span>
                    <a href="{{ route('transaksi.show', $order) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-credit-card"></i> Bayar Sekarang
                    </a>
                @elseif($order->status === \App\Models\Order::STATUS_SHIPPED)
                    <a href="{{ route('transaksi.show', $order) }}" class="btn btn-outline-secondary btn-sm">
                        Detail
                    </a>
                    <a href="{{ route('pengiriman.status.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-truck"></i> Lacak Pengiriman
                    </a>
                @else
                    <a href="{{ route('transaksi.show', $order) }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="card border shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-bag-x display-4 text-muted"></i>
            <p class="text-muted mt-3 mb-3">Belum ada transaksi{{ $statusFilter ? ' pada status ini' : '' }}.</p>
            <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm">Mulai Belanja</a>
        </div>
    </div>
@endforelse

<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
