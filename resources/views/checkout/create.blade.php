@extends('layouts.app')
@section('title', 'Checkout Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-cart-check text-primary"></i> Checkout Pesanan</h4>
    <a href="{{ route('katalog.show', $varian->produk_id) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Produk
    </a>
</div>

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <input type="hidden" name="product_variant_id" value="{{ $varian->id }}">
    <input type="hidden" name="quantity" value="{{ $quantity }}">

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- 1. Alamat Pengiriman --}}
            <div class="card border shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt text-primary"></i> 1. Alamat Pengiriman</h6>
                    <a href="{{ route('profil.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil"></i> Ubah Alamat
                    </a>
                </div>
                <div class="card-body">
                    @if($user->punyaAlamatLengkap())
                        <div class="fw-semibold mb-1">{{ $user->name }}
                            @if($user->telepon)
                                <span class="text-muted fw-normal">({{ $user->telepon }})</span>
                            @endif
                        </div>
                        <p class="text-secondary mb-1">{{ $user->alamat_pengiriman }}</p>
                        <p class="text-muted small mb-0">
                            {{ $user->kota }}, {{ $user->provinsi }} {{ $user->kode_pos }}
                        </p>
                    @else
                        <div class="alert alert-warning mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Alamat pengiriman Anda belum lengkap. Silakan isi alamat di halaman Profil terlebih dahulu.
                            </div>
                            <a href="{{ route('profil.index') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-person-lines-fill"></i> Lengkapi Alamat di Profil
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. Pilihan Pengiriman --}}
            <div class="card border shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-truck text-primary"></i> 2. Pilihan Pengiriman</h6>
                </div>
                <div class="card-body">
                    @forelse($shippingMethods as $shippingMethod)
                        <label class="border rounded p-3 d-flex align-items-center gap-3 mb-2" style="cursor: pointer;">
                            <input class="form-check-input mt-0" type="radio" name="shipping_method_id"
                                   value="{{ $shippingMethod->id }}"
                                   data-shipping-cost="{{ $shippingMethod->shipping_cost }}"
                                   {{ (string) old('shipping_method_id', $selectedShippingMethodId) === (string) $shippingMethod->id ? 'checked' : '' }}
                                   required>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $shippingMethod->service_name }}</div>
                                <div class="small text-muted">Estimasi {{ $shippingMethod->estimated_days }} hari</div>
                            </div>
                            <div class="fw-semibold">{{ formatRupiah($shippingMethod->shipping_cost) }}</div>
                        </label>
                    @empty
                        <div class="alert alert-warning mb-0">
                            Belum ada layanan pengiriman aktif. Silakan hubungi admin sebelum melanjutkan checkout.
                        </div>
                    @endforelse
                    @error('shipping_method_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 3. Produk Dipesan --}}
            <div class="card border shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-phone text-primary"></i> 3. Produk Dipesan</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <img src="{{ $varian->produk->gambar_url }}" alt="{{ $varian->produk->nama }}"
                             class="rounded border bg-light p-1"
                             style="width: 84px; height: 84px; object-fit: contain;">
                        <div class="grow">
                            <div class="text-muted small">{{ $varian->produk->merek->nama ?? '-' }}</div>
                            <h6 class="fw-bold mb-1">{{ $varian->produk->nama }}</h6>
                            <div class="small text-secondary mb-1">
                                Varian: <span class="badge bg-light text-dark border">{{ $varian->label }}</span>
                            </div>
                            <div class="small text-muted">
                                {{ formatRupiah($varian->harga) }} &times; {{ $quantity }} unit
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">Subtotal</div>
                            <div class="fw-bold text-primary fs-5">{{ formatRupiah($subtotal) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Metode Pembayaran --}}
            <div class="card border shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bank text-primary"></i> 4. Metode Pembayaran (Transfer Bank / E-Wallet)</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Pilih tujuan transfer. Anda memiliki waktu 24 jam setelah pesanan dibuat untuk mengunggah bukti pembayaran.
                    </p>
                    <div class="d-flex flex-column gap-2">
                        @foreach($bankAccounts as $key => $bank)
                            <label class="border rounded p-3 d-flex align-items-center gap-3" style="cursor: pointer;">
                                <input class="form-check-input mt-0" type="radio" name="payment_method"
                                       value="{{ $key }}" {{ old('payment_method', 'Bank BRI') === $key ? 'checked' : '' }} required>
                                <div class="grow">
                                    <div class="fw-bold">{{ $bank['bank'] }}</div>
                                    <div class="small text-muted">
                                        No. Rekening / Akun: <span class="fw-semibold text-dark">{{ $bank['account_number'] }}</span>
                                        &bull; a.n. {{ $bank['account_name'] }}
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('payment_method')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 5. Ringkasan Pembayaran --}}
        <div class="col-lg-4">
            <div class="card border shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-receipt text-primary"></i> 5. Ringkasan Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal Produk ({{ $quantity }} unit)</span>
                        <span>{{ formatRupiah($subtotal) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Ongkos Kirim</span>
                        <span id="shipping-cost-display" class="fw-semibold">{{ formatRupiah($shippingCost) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold">Total Pembayaran</span>
                        <span id="total-display" class="fw-bold fs-4 text-primary">{{ formatRupiah($total) }}</span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold"
                            {{ $user->punyaAlamatLengkap() && $shippingMethods->isNotEmpty() ? '' : 'disabled' }}>
                        <i class="bi bi-check-circle"></i> Buat Pesanan
                    </button>

                    @if(! $user->punyaAlamatLengkap())
                        <div class="text-muted small text-center mt-2">
                            Lengkapi alamat pengiriman terlebih dahulu untuk membuat pesanan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const radios = document.querySelectorAll('input[name="shipping_method_id"]');
    const shippingCostDisplay = document.getElementById('shipping-cost-display');
    const totalDisplay = document.getElementById('total-display');
    const subtotal = {{ (float) $subtotal }};
    const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            const shippingCost = Number(radio.dataset.shippingCost);
            shippingCostDisplay.textContent = 'Rp ' + formatter.format(shippingCost);
            totalDisplay.textContent = 'Rp ' + formatter.format(subtotal + shippingCost);
        });
    });
});
</script>
@endpush
