@extends('layouts.app')
@section('title', 'S.C.P.-05 — Katalog Smartphone')

@push('styles')
<style>
    /* Hero banner */
    .katalog-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 1rem;
        padding: 2.5rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .katalog-hero::before {
        content: '';
        position: absolute;
        top: -50px; right: -50px;
        width: 300px; height: 300px;
        background: rgba(99, 179, 237, .1);
        border-radius: 50%;
    }
    .katalog-hero .stat-box {
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: .75rem;
        padding: .75rem 1.25rem;
        backdrop-filter: blur(6px);
    }

    /* Filter card */
    .filter-card { border-radius: 1rem; border: 0; box-shadow: 0 2px 12px rgba(0,0,0,.07); }

    /* Produk card */
    .card-produk {
        border-radius: 1rem;
        border: 0;
        box-shadow: 0 2px 12px rgba(0,0,0,.07);
        transition: transform .2s ease, box-shadow .2s ease;
        overflow: hidden;
    }
    .card-produk:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(0,0,0,.14);
    }
    .card-produk .img-wrap {
        background: #f8f9fa;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 1rem;
        position: relative;
    }
    .card-produk .img-wrap img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }
    .badge-merek {
        position: absolute; top: .6rem; left: .6rem;
        background: rgba(0,0,0,.72); color: #fff;
        font-size: .7rem; padding: .25rem .55rem; border-radius: .4rem;
    }
    .badge-kategori {
        position: absolute; top: .6rem; right: .6rem;
        font-size: .7rem; padding: .25rem .55rem; border-radius: .4rem;
    }
    .badge-habis {
        position: absolute; bottom: .6rem; left: 50%; transform: translateX(-50%);
        background: rgba(220,53,69,.85); color: #fff;
        font-size: .7rem; padding: .2rem .7rem; border-radius: .4rem;
    }
    .stars-sm { color: #f59e0b; font-size: .78rem; }
    .sort-select { max-width: 180px; }
    .aktif-filter-tag {
        display: inline-flex; align-items: center; gap: .3rem;
        background: #e0f0ff; color: #1565c0;
        border-radius: 2rem; padding: .2rem .75rem; font-size: .8rem;
    }
    .aktif-filter-tag a { color: inherit; text-decoration: none; }
    .empty-state { padding: 4rem 1rem; }
</style>
@endpush

@section('content')

{{-- ===== HERO BANNER ===== --}}
<div class="katalog-hero mb-4">
    <div class="row align-items-center g-3">
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-phone fs-2 text-info"></i>
                <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3">
                    E-Commerce Smartphone
                </span>
            </div>
            <h1 class="fw-bold fs-3 mb-1">S.C.P.-05 Katalog</h1>
            <p class="text-white-50 mb-0 small">
                Temukan smartphone terbaik dari berbagai merek ternama. Spesifikasi lengkap, harga transparan, stok real-time.
            </p>
        </div>
        <div class="col-md-5">
            <div class="d-flex gap-3 justify-content-md-end flex-wrap">
                <div class="stat-box text-center">
                    <div class="fs-3 fw-bold text-info">{{ $totalProduk }}</div>
                    <div class="small text-white-50">Produk</div>
                </div>
                <div class="stat-box text-center">
                    <div class="fs-3 fw-bold text-warning">{{ $totalMerek }}</div>
                    <div class="small text-white-50">Merek</div>
                </div>
                <div class="stat-box text-center">
                    <div class="fs-3 fw-bold text-success">{{ count($kategoriList) }}</div>
                    <div class="small text-white-50">Kategori</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== FILTER & PENCARIAN ===== --}}
<div class="card filter-card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('katalog.index') }}">
            <div class="row g-2 align-items-end">
                {{-- Search --}}
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-1">
                        <i class="bi bi-search"></i> Cari Smartphone
                    </label>
                    <input type="text" name="cari" class="form-control form-control-sm"
                           placeholder="Nama produk, e.g. Samsung Galaxy…" value="{{ $cari }}">
                </div>

                {{-- Merek --}}
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Merek</label>
                    <select name="merek" class="form-select form-select-sm">
                        <option value="">Semua Merek</option>
                        @foreach($merekList as $m)
                            <option value="{{ $m->id }}" {{ $merekId == $m->id ? 'selected' : '' }}>
                                {{ $m->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Kategori --}}
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->value }}" {{ $kategori == $kat->value ? 'selected' : '' }}>
                                {{ $kat->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Sort --}}
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Urutkan</label>
                    <select name="sort" class="form-select form-select-sm">
                        <option value="terbaru"    {{ $sort === 'terbaru'    ? 'selected' : '' }}>Terbaru</option>
                        <option value="harga_asc"  {{ $sort === 'harga_asc'  ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="harga_desc" {{ $sort === 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="nama_asc"   {{ $sort === 'nama_asc'   ? 'selected' : '' }}>Nama A–Z</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    @if($cari || $merekId || $kategori || $sort !== 'terbaru')
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-danger btn-sm" title="Reset">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ===== ACTIVE FILTERS TAGS ===== --}}
@if($cari || $merekId || $kategori)
<div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
    <span class="small text-muted">Filter aktif:</span>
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

{{-- ===== INFO HASIL ===== --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">
        Menampilkan <strong>{{ $produk->firstItem() }}–{{ $produk->lastItem() }}</strong>
        dari <strong>{{ $produk->total() }}</strong> smartphone
    </p>
</div>

{{-- ===== GRID PRODUK ===== --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
    @forelse($produk as $p)
        <div class="col">
            <div class="card card-produk h-100">
                {{-- Gambar --}}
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

                {{-- Body --}}
                <div class="card-body d-flex flex-column px-3 py-2">
                    <h6 class="fw-bold mb-1 text-truncate" title="{{ $p->nama }}">
                        <a href="{{ route('katalog.show', $p) }}" class="text-decoration-none text-dark stretched-link">
                            {{ $p->nama }}
                        </a>
                    </h6>

                    {{-- Rating --}}
                    @php
                        $avg = round($p->ulasan_avg_rating ?? 0, 1);
                        $cnt = $p->ulasan_count ?? 0;
                    @endphp
                    <div class="stars-sm mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($avg) ? '-fill' : ($i - 0.5 <= $avg ? '-half' : '') }}"></i>
                        @endfor
                        <span class="text-muted" style="font-size:.75rem;">
                            {{ $avg > 0 ? $avg : '—' }} ({{ $cnt }})
                        </span>
                    </div>

                    {{-- Harga --}}
                    <div class="mt-auto pt-1">
                        <div class="text-muted" style="font-size:.72rem;">Mulai dari</div>
                        <div class="text-primary fw-bold fs-6">{{ formatRupiah($p->harga_mulai) }}</div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
                    <a href="{{ route('katalog.show', $p) }}"
                       class="btn btn-outline-primary btn-sm w-100">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center empty-state bg-white rounded-3 shadow-sm">
                <i class="bi bi-phone-vibrate display-1 text-muted"></i>
                <h5 class="mt-3 text-muted">Tidak ada smartphone yang cocok</h5>
                <p class="text-muted small mb-3">Coba ubah kata kunci atau sesuaikan filter.</p>
                <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-counterclockwise"></i> Tampilkan Semua
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- ===== PAGINATION ===== --}}
<div class="d-flex justify-content-center">
    {{ $produk->links() }}
</div>

@endsection
