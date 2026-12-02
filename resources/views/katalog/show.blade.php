@extends('layouts.app')
@section('title', $produk->nama . ' — Spesifikasi & Harga')

@push('styles')
<style>
    .img-panel { position: sticky; top: 1.5rem; }
    .img-panel .img-box {
        background: #f8fafc;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        height: 360px; overflow: hidden; padding: 1.5rem;
    }
    .img-panel .img-box img { max-height: 100%; max-width: 100%; object-fit: contain; }

    .stars { color: #f59e0b; font-size: 1rem; }
    .stars-sm { color: #f59e0b; font-size: .85rem; }
    .rating-bar .progress { height: 8px; border-radius: 4px; background: rgba(15, 23, 42, 0.08); }

    .varian-card {
        border: 1px solid rgba(15, 23, 42, 0.10);
        background: rgba(255, 255, 255, 0.85);
        border-radius: 14px;
        padding: .95rem 1.1rem;
        transition: border-color .15s, background .15s;
    }
    .varian-card:hover { border-color: #0ea5e9; background: rgba(14, 165, 233, 0.05); }
    .varian-card.habis { opacity: .55; }

    .spek-table { color: var(--ink); border-color: rgba(15, 23, 42, 0.08); }
    .spek-table td {
        padding: .55rem .85rem;
        font-size: .88rem;
        background: transparent !important;
        color: var(--ink);
        border-color: rgba(15, 23, 42, 0.08);
    }
    .spek-table tr:nth-child(even) td { background: rgba(241, 245, 249, 0.7) !important; }
    .spek-table td:first-child { font-weight: 600; color: var(--ink-muted); width: 38%; }

    .avatar-circle {
        width: 42px; height: 42px;
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 1rem;
    }

    .terkait-card {
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s, box-shadow .2s;
        color: var(--ink);
    }
    .terkait-card:hover {
        transform: translateY(-4px);
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }
    .terkait-card .img-sm {
        height: 135px; background: #f8fafc;
        display: flex; align-items: center; justify-content: center;
        padding: .6rem;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
    }
    .terkait-card .img-sm img { max-height: 100%; max-width: 100%; object-fit: contain; }

    .section-heading {
        font-size: 1rem; font-weight: 700; color: var(--ink);
        border-left: 3px solid var(--sky-accent); padding-left: .75rem;
    }
    .price-sky-lg { color: var(--sky-accent); font-weight: 700; font-size: 1.9rem; }
</style>
@endpush

@section('content')

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb breadcrumb-glass">
        <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
        <li class="breadcrumb-item">
            <a href="{{ route('katalog.index', ['merek' => $produk->merek_id]) }}">{{ $produk->merek->nama }}</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('katalog.index', ['kategori' => $produk->kategori->value]) }}">{{ $produk->kategori->label() }}</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">{{ $produk->nama }}</li>
    </ol>
</nav>

<div class="row g-4 mb-5">

    <div class="col-lg-5">
        <div class="img-panel">
            <div class="glass-panel p-3 mb-3">
                <div class="img-box">
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}">
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <span class="badge bg-dark px-3 py-2 rounded-pill">
                    <i class="bi bi-award"></i> {{ $produk->merek->nama }}
                </span>
                @php
                    $katColor = match($produk->kategori->value) {
                        'Flagship'    => 'bg-danger',
                        'Gaming'      => 'bg-warning text-dark',
                        'Mid-range'   => 'bg-success',
                        'Entry-level' => 'bg-secondary',
                        default       => 'bg-primary',
                    };
                @endphp
                <span class="badge {{ $katColor }} px-3 py-2 rounded-pill">
                    <i class="bi bi-tag"></i> {{ $produk->kategori->label() }}
                </span>
                @if($produk->total_stok === 0)
                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                        <i class="bi bi-x-circle"></i> Stok Produk Habis (0 unit)
                    </span>
                @elseif($produk->total_stok <= 5)
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                        <i class="bi bi-exclamation-triangle"></i> Stok Menipis ({{ $produk->total_stok }} unit)
                    </span>
                @else
                    <span class="badge bg-success px-3 py-2 rounded-pill">
                        <i class="bi bi-check-circle"></i> Total Stok: {{ $produk->total_stok }} unit
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">

        <div class="glass-panel p-4 mb-4">
            <h2 class="fw-bold text-ink mb-1 fs-4">{{ $produk->nama }}</h2>

            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($ratingRata) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <span class="fw-bold text-ink">{{ $ratingRata > 0 ? $ratingRata : '—' }}</span>
                <span class="text-ink-muted small">({{ $jumlahUlasan }} ulasan)</span>
            </div>

            <div class="text-ink-muted small mb-1">Harga mulai dari:</div>
            <div class="price-sky-lg mb-3">{{ formatRupiah($produk->harga_mulai) }}</div>

            <hr style="border-color: rgba(15, 23, 42, 0.08);">

            @if($produk->deskripsi)
                <h6 class="section-heading mb-3"><i class="bi bi-info-circle" style="color: var(--sky-accent);"></i> Deskripsi</h6>
                <div class="text-ink-soft small lh-lg mb-4" style="white-space: pre-line;">{{ $produk->deskripsi }}</div>
            @endif

            @if($produk->spesifikasi->isNotEmpty())
                <h6 class="section-heading mb-3"><i class="bi bi-list-check" style="color: var(--sky-accent);"></i> Spesifikasi Teknis</h6>
                <div class="table-responsive mb-2">
                    <table class="table table-bordered spek-table mb-0">
                        <tbody>
                            @foreach($produk->spesifikasi as $spek)
                                <tr>
                                    <td>{{ $spek->nama_spek }}</td>
                                    <td>{{ $spek->nilai_spek }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="glass-panel p-4 mb-4">
            <h6 class="section-heading mb-3"><i class="bi bi-phone-fill" style="color: var(--sky-accent);"></i> Pilihan Varian &amp; Pembelian</h6>
            <p class="text-ink-muted small mb-3">Pilih spesifikasi RAM, penyimpanan, dan warna yang diinginkan.</p>
                @if($produk->total_stok === 0)
                    <div class="alert alert-danger py-2 px-3 small mb-3">
                        <i class="bi bi-x-octagon"></i> Seluruh varian pada produk ini sedang habis dan belum dapat di-checkout.
                    </div>
                @endif

            <div class="d-flex flex-column gap-3">
                @forelse($produk->varian as $v)
                    <div class="varian-card {{ $v->stok === 0 ? 'habis' : '' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-bold text-ink mb-1">
                                    <i class="bi bi-cpu" style="color: var(--sky-accent);"></i> {{ $v->ram }}
                                    &nbsp;<span class="text-ink-muted fw-normal">/</span>&nbsp;
                                    <i class="bi bi-hdd" style="color: var(--sky-accent);"></i> {{ $v->penyimpanan }}
                                    &nbsp;
                                    <span class="badge rounded-pill bg-light text-dark border" style="font-size:.7rem;">
                                        {{ $v->warna }}
                                    </span>
                                </div>
                                <span class="badge bg-{{ $v->badge_stok }} small">
                                    {{ $v->label_stok }}
                                    @if($v->stok > 0) (sisa {{ $v->stok }}) @endif
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3">
                                <div class="text-end">
                                    <div class="text-ink-muted" style="font-size:.72rem;">Harga</div>
                                    <div class="price-accent fs-5">{{ formatRupiah($v->harga) }}</div>
                                </div>

                                @if(!auth()->check() || auth()->user()->isPembeli())
                                    @if($v->stok > 0)
                                        @if(Route::has('checkout.create'))
                                            <form action="{{ route('checkout.create') }}" method="GET" class="d-flex align-items-center gap-2">
                                                <input type="hidden" name="product_variant_id" value="{{ $v->id }}">
                                                <input type="number" name="quantity" value="1" min="1" max="{{ $v->stok }}"
                                                       class="form-control form-control-sm text-center" style="width: 66px;"
                                                       aria-label="Jumlah beli">
                                                <button type="submit" class="btn-sky-pill py-1 px-3" style="font-size:.86rem;">
                                                    <i class="bi bi-cart-check"></i> Beli Sekarang
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn-glass-pill py-1 px-3" disabled
                                                    title="Checkout aktif setelah modul Transaksi dipasang">
                                                <i class="bi bi-cart-plus"></i> Beli
                                            </button>
                                        @endif
                                    @else
                                        <button class="btn btn-secondary btn-sm rounded-pill px-3" disabled>
                                            <i class="bi bi-x-circle"></i> Habis
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Belum ada varian tersedia untuk produk ini.
                    </div>
                @endforelse
            </div>
        </div>

        @if($jumlahUlasan > 0)
        <div class="glass-panel p-4 mb-4">
            <h6 class="section-heading mb-3"><i class="bi bi-bar-chart text-warning"></i> Ringkasan Ulasan</h6>
            <div class="row g-3 align-items-center">
                <div class="col-4 text-center">
                    <div class="display-5 fw-bold text-warning">{{ $ratingRata }}</div>
                    <div class="stars mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($ratingRata) ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <div class="text-ink-muted small">{{ $jumlahUlasan }} ulasan</div>
                </div>
                <div class="col-8">
                    @foreach($distribusiRating as $bintang => $jumlah)
                        <div class="d-flex align-items-center gap-2 mb-1 rating-bar">
                            <span class="text-ink-muted small" style="width:16px;">{{ $bintang }}</span>
                            <i class="bi bi-star-fill text-warning" style="font-size:.7rem;"></i>
                            <div class="progress flex-grow-1">
                                <div class="progress-bar bg-warning"
                                     style="width:{{ $jumlahUlasan > 0 ? round($jumlah / $jumlahUlasan * 100) : 0 }}%"></div>
                            </div>
                            <span class="text-ink-muted small" style="width:20px;">{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

<div class="mb-5">
    <h5 class="section-heading mb-4"><i class="bi bi-chat-left-quote" style="color: var(--sky-accent);"></i> Ulasan Pembeli</h5>

    @if($produk->ulasan->isEmpty())
        <div class="glass-panel text-center py-5">
            <i class="bi bi-chat-square display-4 text-ink-muted"></i>
            <p class="text-ink-muted mt-3 mb-0">Belum ada ulasan untuk produk ini.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($produk->ulasan as $u)
                <div class="col-12 col-md-6">
                    <div class="glass-panel p-3">
                        <div class="d-flex gap-3">
                            <div class="avatar-circle flex-shrink-0">
                                {{ mb_strtoupper(mb_substr($u->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-semibold text-ink">{{ $u->user->name ?? 'Pengguna' }}</span>
                                    <span class="text-ink-muted small">{{ $u->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="stars-sm mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $u->rating ? '-fill' : '' }}"></i>
                                    @endfor
                                </div>
                                @if($u->komentar)
                                    <p class="text-ink-soft small mb-0">{{ $u->komentar }}</p>
                                @else
                                    <p class="text-ink-muted fst-italic small mb-0">Tanpa komentar.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @includeIf('review.partials.form', ['produk' => $produk])
</div>

@if($produkTerkait->isNotEmpty())
<div class="mb-4">
    <h5 class="section-heading mb-4">
        <i class="bi bi-grid" style="color: var(--sky-accent);"></i> Produk Terkait dari {{ $produk->merek->nama }}
    </h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($produkTerkait as $t)
            <div class="col">
                <div class="terkait-card h-100 d-flex flex-column">
                    <div class="img-sm">
                        <img src="{{ $t->gambar_url }}" alt="{{ $t->nama }}" loading="lazy">
                    </div>
                    <div class="p-3 flex-grow-1">
                        <p class="fw-semibold mb-1 small text-truncate text-ink" title="{{ $t->nama }}">{{ $t->nama }}</p>
                        @php $avgT = round($t->ulasan_avg_rating ?? 0, 1) @endphp
                        <div class="stars-sm mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($avgT) ? '-fill' : '' }}"></i>
                            @endfor
                            <span class="text-ink-muted" style="font-size:.72rem;">({{ $t->ulasan_count ?? 0 }})</span>
                        </div>
                        <div class="price-accent small">{{ formatRupiah($t->harga_mulai) }}</div>
                    </div>
                    <div class="px-3 pb-3">
                        <a href="{{ route('katalog.show', $t) }}" class="btn-glass-pill w-100 justify-content-center py-1" style="font-size:.8rem;">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

@endsection
