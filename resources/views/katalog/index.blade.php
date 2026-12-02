@extends('layouts.app')
@section('title', 'S.C.P.-05 — Katalog Smartphone')

@push('styles')
<style>
    .badge-merek {
        position: absolute; top: .65rem; left: .65rem;
        background: rgba(15, 23, 42, 0.85); color: #fff;
        font-size: .72rem; font-weight: 600;
        padding: .28rem .65rem; border-radius: 999px;
    }
    .badge-kategori {
        position: absolute; top: .65rem; right: .65rem;
        font-size: .72rem; font-weight: 600;
        padding: .28rem .65rem; border-radius: 999px;
    }
    .badge-habis {
        position: absolute; bottom: .65rem; left: 50%; transform: translateX(-50%);
        background: rgba(220, 53, 69, 0.94); color: #fff;
        font-size: .72rem; font-weight: 600;
        padding: .28rem .85rem; border-radius: 999px;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.25);
    }
    .card-produk.habis .img-wrap img {
        opacity: .55;
        filter: grayscale(25%);
    }
    .stars-sm { color: #f59e0b; font-size: .8rem; }
    .price-sky { color: #0284c7; font-weight: 700; font-size: 1.08rem; }
    .mini-bars {
        display: flex; align-items: flex-end; gap: 6px; height: 42px; margin-top: 12px;
    }
    .mini-bars span {
        flex: 1; border-radius: 6px 6px 2px 2px;
        background: linear-gradient(180deg, rgba(14, 165, 233, 0.35), rgba(14, 165, 233, 0.08));
        border: 1px solid rgba(14, 165, 233, 0.25);
    }
</style>
@endpush

@section('hero_frame')
<section class="container pt-4 pb-2">
    <div class="glass-frame">
        @include('layouts.partials.topbar')

        <div class="glass-hero-body">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="hero-headline">
                        Smartphones<br>
                        That Power<br>
                        Your Day
                    </h1>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <a href="#daftar-produk" class="btn-sky-pill">
                            <i class="bi bi-phone"></i> Jelajahi Katalog
                        </a>
                        <a href="#filter-merek" class="btn-glass-pill">
                            <i class="bi bi-sliders"></i> Filter Merek
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-subline">
                        Temukan smartphone pilihan dari berbagai merek ternama.
                        Spesifikasi teknis lengkap, pilihan varian RAM &amp; penyimpanan,
                        serta informasi stok real-time dalam satu katalog terstruktur.
                    </div>
                </div>
            </div>

            <div class="hero-hairline-divider">
                <div class="row align-items-end g-4">
                    <div class="col-lg-5 d-flex flex-column justify-content-between gap-4">
                        <p class="text-ink-muted small mb-0" style="max-width: 280px;">
                            Katalog terkurasi untuk kebutuhan harian, gaming, hingga flagship profesional.
                        </p>
                        <div>
                            <a href="#filter-merek" class="scroll-down-hint">
                                <i class="bi bi-mouse"></i> Scroll down
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="hero-mini-card">
                                    <h6>{{ $totalProduk }} Produk Tersedia</h6>
                                    <p>Bandingkan varian RAM, penyimpanan, warna, dan harga terbaik.</p>
                                    <div class="mini-bars" aria-hidden="true">
                                        <span style="height: 45%"></span>
                                        <span style="height: 65%"></span>
                                        <span style="height: 40%"></span>
                                        <span style="height: 82%"></span>
                                        <span style="height: 100%"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="hero-mini-card d-flex flex-column justify-content-between">
                                    <div>
                                        <h6>{{ $totalMerek }} Merek Terpercaya</h6>
                                        <p>Xiaomi, POCO, OPPO, vivo, Samsung, Realme dalam {{ count($kategoriList) }} kategori.</p>
                                    </div>
                                    <div class="text-end mt-2">
                                        <i class="bi bi-shield-check fs-2" style="color: var(--sky-accent);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')

<div id="filter-merek" class="glass-panel p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('katalog.index') }}#daftar-produk">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold text-ink-muted mb-1">
                    <i class="bi bi-search"></i> Cari Smartphone
                </label>
                <input type="text" name="cari" class="form-control form-control-sm"
                       placeholder="Nama produk, mis. Galaxy S24..." value="{{ $cari }}">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-ink-muted mb-1">Merek</label>
                <select name="merek" class="form-select form-select-sm">
                    <option value="">Semua Merek</option>
                    @foreach($merekList as $m)
                        <option value="{{ $m->id }}" {{ $merekId == $m->id ? 'selected' : '' }}>
                            {{ $m->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-ink-muted mb-1">Kategori</label>
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->value }}" {{ $kategori == $kat->value ? 'selected' : '' }}>
                            {{ $kat->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold text-ink-muted mb-1">Urutkan</label>
                <select name="sort" class="form-select form-select-sm">
                    <option value="terbaru"    {{ $sort === 'terbaru'    ? 'selected' : '' }}>Terbaru</option>
                    <option value="harga_asc"  {{ $sort === 'harga_asc'  ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="harga_desc" {{ $sort === 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="nama_asc"   {{ $sort === 'nama_asc'   ? 'selected' : '' }}>Nama A–Z</option>
                </select>
            </div>

            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn-sky-pill justify-content-center flex-grow-1 py-1 px-3" style="font-size:.85rem;">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                @if($cari || $merekId || $kategori || $sort !== 'terbaru')
                    <a href="{{ route('katalog.index') }}#daftar-produk" class="btn-glass-pill py-1 px-2" title="Reset Filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

@if($cari || $merekId || $kategori)
<div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    <span class="small text-ink-muted">Filter aktif:</span>
    @if($cari)
        <span class="aktif-filter-tag">
            <i class="bi bi-search"></i> "{{ $cari }}"
            <a href="{{ request()->fullUrlWithoutQuery(['cari']) }}"><i class="bi bi-x"></i></a>
        </span>
    @endif
    @if($merekId)
        @php $namaM = $merekList->firstWhere('id', $merekId)?->nama ?? $merekId @endphp
        <span class="aktif-filter-tag">
            <i class="bi bi-award"></i> {{ $namaM }}
            <a href="{{ request()->fullUrlWithoutQuery(['merek']) }}"><i class="bi bi-x"></i></a>
        </span>
    @endif
    @if($kategori)
        <span class="aktif-filter-tag">
            <i class="bi bi-tag"></i> {{ $kategori }}
            <a href="{{ request()->fullUrlWithoutQuery(['kategori']) }}"><i class="bi bi-x"></i></a>
        </span>
    @endif
</div>
@endif

<div id="daftar-produk" class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-semibold text-ink mb-0">Daftar Smartphone</h5>
    <p class="text-ink-muted small mb-0">
        Menampilkan <strong class="text-ink">{{ $produk->firstItem() ?? 0 }}–{{ $produk->lastItem() ?? 0 }}</strong>
        dari <strong class="text-ink">{{ $produk->total() }}</strong> produk
    </p>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
    @forelse($produk as $p)
        <div class="col">
            <div class="card card-produk h-100 {{ $p->total_stok === 0 ? 'habis' : '' }}">
                <div class="img-wrap">
                    <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy">
                    <span class="badge-merek">{{ $p->merek->nama }}</span>
                    @php
                        $katColor = match($p->kategori->value) {
                            'Flagship'    => 'bg-danger',
                            'Gaming'      => 'bg-warning text-dark',
                            'Mid-range'   => 'bg-success',
                            'Entry-level' => 'bg-secondary',
                            default       => 'bg-primary',
                        };
                    @endphp
                    <span class="badge-kategori badge {{ $katColor }}">{{ $p->kategori->label() }}</span>
                    @if($p->total_stok === 0)
                        <span class="badge-habis">Stok Habis</span>
                    @endif
                </div>

                <div class="card-body d-flex flex-column px-3 py-3">
                    <h6 class="fw-bold mb-1 text-truncate text-ink" title="{{ $p->nama }}">
                        <a href="{{ route('katalog.show', $p) }}" class="text-decoration-none text-ink stretched-link">
                            {{ $p->nama }}
                        </a>
                    </h6>

                    @php
                        $avg = round($p->ulasan_avg_rating ?? 0, 1);
                        $cnt = $p->ulasan_count ?? 0;
                    @endphp
                    <div class="stars-sm mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($avg) ? '-fill' : ($i - 0.5 <= $avg ? '-half' : '') }}"></i>
                        @endfor
                        <span class="text-ink-muted" style="font-size:.75rem;">
                            {{ $avg > 0 ? $avg : '—' }} ({{ $cnt }})
                        </span>
                    </div>

                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-ink-muted" style="font-size:.72rem;">Mulai dari</span>
                            @if($p->total_stok === 0)
                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle" style="font-size:.7rem;">
                                    Stok Habis (0)
                                </span>
                            @elseif($p->total_stok <= 5)
                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size:.7rem;">
                                    Sisa {{ $p->total_stok }} unit
                                </span>
                            @else
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size:.7rem;">
                                    Stok {{ $p->total_stok }} unit
                                </span>
                            @endif
                        </div>
                        <div class="price-sky">{{ formatRupiah($p->harga_mulai) }}</div>
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                    <a href="{{ route('katalog.show', $p) }}" class="btn-glass-pill w-100 justify-content-center py-1" style="font-size:.84rem;">
                        @if($p->total_stok === 0)
                            <i class="bi bi-x-circle text-danger"></i> Stok Habis &bull; Detail
                        @else
                            <i class="bi bi-eye"></i> Lihat Detail
                        @endif
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="glass-panel text-center py-5">
                <i class="bi bi-phone-vibrate display-1 text-ink-muted"></i>
                <h5 class="mt-3 text-ink">Tidak ada smartphone yang cocok</h5>
                <p class="text-ink-muted small mb-3">Coba ubah kata kunci atau sesuaikan filter.</p>
                <a href="{{ route('katalog.index') }}" class="btn-sky-pill py-2 px-4">
                    <i class="bi bi-arrow-counterclockwise"></i> Tampilkan Semua
                </a>
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mb-5">
    {{ $produk->links() }}
</div>

<section id="tentang-kami" class="glass-panel p-4 mb-3">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <h5 class="fw-bold text-ink mb-1"><i class="bi bi-info-circle" style="color: var(--sky-accent);"></i> Tentang S.C.P.-05</h5>
            <p class="text-ink-muted small mb-0">
                S.C.P.-05 adalah platform e-commerce katalog penjualan smartphone berbasis web yang menyajikan informasi produk,
                spesifikasi teknis, varian RAM/penyimpanan, dan ketersediaan stok secara terstruktur dan mudah diakses.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="#filter-merek" class="btn-glass-pill py-2 px-3" style="font-size:.85rem;">
                <i class="bi bi-arrow-up"></i> Kembali ke Atas
            </a>
        </div>
    </div>
</section>

@endsection
