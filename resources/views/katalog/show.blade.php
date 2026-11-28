@extends('layouts.app')
@section('title', $produk->nama . ' — Spesifikasi & Harga')

@push('styles')
<style>
    /* Sticky image panel */
    .img-panel { position: sticky; top: 1.5rem; }
    .img-panel .img-box {
        background: #f8f9fa;
        border-radius: 1rem;
        display: flex; align-items: center; justify-content: center;
        height: 360px; overflow: hidden; padding: 1.5rem;
    }
    .img-panel .img-box img { max-height: 100%; max-width: 100%; object-fit: contain; }

    /* Rating stars */
    .stars { color: #f59e0b; font-size: 1rem; }
    .stars-sm { color: #f59e0b; font-size: .85rem; }
    .rating-bar .progress { height: 8px; border-radius: 4px; }

    /* Varian card */
    .varian-card {
        border: 2px solid #dee2e6;
        border-radius: .75rem;
        padding: .9rem 1rem;
        cursor: pointer;
        transition: border-color .15s, background .15s;
    }
    .varian-card:hover, .varian-card.active { border-color: #0d6efd; background: #f0f5ff; }
    .varian-card.habis { opacity: .55; cursor: not-allowed; }

    /* Spesifikasi table */
    .spek-table td { padding: .45rem .75rem; font-size: .88rem; }
    .spek-table tr:nth-child(even) td { background: #f8f9fa; }
    .spek-table td:first-child { font-weight: 600; color: #374151; width: 38%; }

    /* Ulasan */
    .ulasan-card { border: 0; border-radius: .75rem; box-shadow: 0 1px 6px rgba(0,0,0,.07); }
    .avatar-circle {
        width: 42px; height: 42px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-weight: 700; font-size: 1rem;
    }

    /* Produk terkait */
    .terkait-card { border: 0; border-radius: .75rem; box-shadow: 0 1px 8px rgba(0,0,0,.07); transition: transform .2s; }
    .terkait-card:hover { transform: translateY(-4px); }
    .terkait-card .img-sm {
        height: 130px; background: #f8f9fa;
        display: flex; align-items: center; justify-content: center;
        border-radius: .75rem .75rem 0 0; overflow: hidden; padding: .5rem;
    }
    .terkait-card .img-sm img { max-height: 100%; max-width: 100%; object-fit: contain; }

    /* Section heading */
    .section-heading { font-size: 1rem; font-weight: 700; border-left: 4px solid #0d6efd; padding-left: .75rem; }
</style>
@endpush

@section('content')

{{-- ===== BREADCRUMB ===== --}}
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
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

    {{-- ===== KOLOM KIRI: GAMBAR ===== --}}
    <div class="col-lg-5">
        <div class="img-panel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="img-box">
                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}">
                </div>
            </div>

            {{-- Badge Merek & Kategori --}}
            <div class="d-flex gap-2 flex-wrap">
                <span class="badge bg-dark px-3 py-2 fs-7">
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
                <span class="badge {{ $katColor }} px-3 py-2">
                    <i class="bi bi-tag"></i> {{ $produk->kategori->label() }}
                </span>
                @if($produk->total_stok === 0)
                    <span class="badge bg-danger px-3 py-2">
                        <i class="bi bi-x-circle"></i> Stok Habis
                    </span>
                @else
                    <span class="badge bg-success px-3 py-2">
                        <i class="bi bi-check-circle"></i> Tersedia
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== KOLOM KANAN: INFO & VARIAN ===== --}}
    <div class="col-lg-7">

        {{-- ---- Info Produk ---- --}}
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h2 class="fw-bold text-dark mb-1 fs-4">{{ $produk->nama }}</h2>

            {{-- Rating ringkasan --}}
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= round($ratingRata) ? '-fill' : '' }}"></i>
                    @endfor
                </div>
                <span class="fw-bold">{{ $ratingRata > 0 ? $ratingRata : '—' }}</span>
                <span class="text-muted small">({{ $jumlahUlasan }} ulasan)</span>
            </div>

            <div class="text-muted small mb-1">Harga mulai dari:</div>
            <div class="text-primary fw-bold fs-2 mb-3">{{ formatRupiah($produk->harga_mulai) }}</div>

            <hr>

            {{-- ---- Deskripsi ---- --}}
            @if($produk->deskripsi)
                <h6 class="section-heading mb-3"><i class="bi bi-info-circle text-primary"></i> Deskripsi</h6>
                <div class="text-secondary small lh-lg mb-4" style="white-space: pre-line;">{{ $produk->deskripsi }}</div>
            @endif

            {{-- ---- Spesifikasi Teknis ---- --}}
            @if($produk->spesifikasi->isNotEmpty())
                <h6 class="section-heading mb-3"><i class="bi bi-list-check text-info"></i> Spesifikasi Teknis</h6>
                <div class="table-responsive mb-4">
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

        {{-- ---- Pilihan Varian & Pembelian ---- --}}
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="section-heading mb-3"><i class="bi bi-phone-fill text-success"></i> Pilihan Varian & Pembelian</h6>
            <p class="text-muted small mb-3">Pilih spesifikasi RAM, penyimpanan, dan warna yang diinginkan.</p>

            <div class="d-flex flex-column gap-3">
                @forelse($produk->varian as $v)
                    <div class="varian-card {{ $v->stok === 0 ? 'habis' : '' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            {{-- Label varian --}}
                            <div>
                                <div class="fw-bold mb-1">
                                    <i class="bi bi-cpu text-primary"></i> {{ $v->ram }}
                                    &nbsp;<span class="text-muted fw-normal">/</span>&nbsp;
                                    <i class="bi bi-hdd text-info"></i> {{ $v->penyimpanan }}
                                    &nbsp;
                                    <span class="badge rounded-pill"
                                          style="background:{{ $v->warna === 'Hitam' ? '#222' : ($v->warna === 'Putih' ? '#e9ecef' : ($v->warna === 'Biru' ? '#0d6efd' : ($v->warna === 'Merah' ? '#dc3545' : '#6c757d'))) }};
                                                 color:{{ in_array($v->warna, ['Putih']) ? '#333' : '#fff' }}; font-size:.7rem;">
                                        {{ $v->warna }}
                                    </span>
                                </div>
                                <span class="badge bg-{{ $v->badge_stok }} small">
                                    {{ $v->label_stok }}
                                    @if($v->stok > 0) (sisa {{ $v->stok }}) @endif
                                </span>
                            </div>

                            {{-- Harga & tombol beli --}}
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-end">
                                    <div class="text-muted" style="font-size:.72rem;">Harga</div>
                                    <div class="text-primary fw-bold fs-5">{{ formatRupiah($v->harga) }}</div>
                                </div>

                                @if(Route::has('checkout.create'))
                                    @if($v->stok > 0)
                                        <a href="{{ route('checkout.create', ['varian' => $v->id]) }}"
                                           class="btn btn-primary px-3">
                                            <i class="bi bi-cart-check"></i> Beli
                                        </a>
                                    @else
                                        <button class="btn btn-secondary px-3" disabled>
                                            <i class="bi bi-x-circle"></i> Habis
                                        </button>
                                    @endif
                                @else
                                    @if($v->stok > 0)
                                        <button class="btn btn-outline-primary px-3" disabled
                                                title="Checkout aktif setelah modul Transaksi dipasang">
                                            <i class="bi bi-cart-plus"></i> Beli
                                        </button>
                                    @else
                                        <button class="btn btn-outline-secondary px-3" disabled>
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

        {{-- ---- Distribusi Rating ---- --}}
        @if($jumlahUlasan > 0)
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="section-heading mb-3"><i class="bi bi-bar-chart text-warning"></i> Ringkasan Ulasan</h6>
            <div class="row g-3 align-items-center">
                <div class="col-4 text-center">
                    <div class="display-5 fw-bold text-warning">{{ $ratingRata }}</div>
                    <div class="stars mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($ratingRata) ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <div class="text-muted small">{{ $jumlahUlasan }} ulasan</div>
                </div>
                <div class="col-8">
                    @foreach($distribusiRating as $bintang => $jumlah)
                        <div class="d-flex align-items-center gap-2 mb-1 rating-bar">
                            <span class="text-muted small" style="width:16px;">{{ $bintang }}</span>
                            <i class="bi bi-star-fill text-warning" style="font-size:.7rem;"></i>
                            <div class="progress flex-grow-1">
                                <div class="progress-bar bg-warning"
                                     style="width:{{ $jumlahUlasan > 0 ? round($jumlah / $jumlahUlasan * 100) : 0 }}%"></div>
                            </div>
                            <span class="text-muted small" style="width:20px;">{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

{{-- ===== ULASAN PEMBELI ===== --}}
<div class="mb-5">
    <h5 class="section-heading mb-4"><i class="bi bi-chat-left-quote text-primary"></i> Ulasan Pembeli</h5>

    @if($produk->ulasan->isEmpty())
        <div class="text-center py-5 bg-white rounded-3 shadow-sm">
            <i class="bi bi-chat-square display-4 text-muted"></i>
            <p class="text-muted mt-3 mb-0">Belum ada ulasan untuk produk ini.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($produk->ulasan as $u)
                <div class="col-12 col-md-6">
                    <div class="card ulasan-card p-3">
                        <div class="d-flex gap-3">
                            <div class="avatar-circle flex-shrink-0">
                                {{ mb_strtoupper(mb_substr($u->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-semibold">{{ $u->user->name ?? 'Pengguna' }}</span>
                                    <span class="text-muted small">{{ $u->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="stars-sm mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $u->rating ? '-fill' : '' }}"></i>
                                    @endfor
                                </div>
                                @if($u->komentar)
                                    <p class="text-secondary small mb-0">{{ $u->komentar }}</p>
                                @else
                                    <p class="text-muted fst-italic small mb-0">Tanpa komentar.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Slot untuk modul review (form tambah ulasan dari modul lain) --}}
    @includeIf('review.partials.form', ['produk' => $produk])
</div>

{{-- ===== PRODUK TERKAIT ===== --}}
@if($produkTerkait->isNotEmpty())
<div class="mb-5">
    <h5 class="section-heading mb-4">
        <i class="bi bi-grid text-secondary"></i> Produk Terkait dari {{ $produk->merek->nama }}
    </h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($produkTerkait as $t)
            <div class="col">
                <div class="card terkait-card h-100">
                    <div class="img-sm">
                        <img src="{{ $t->gambar_url }}" alt="{{ $t->nama }}" loading="lazy">
                    </div>
                    <div class="card-body px-3 py-2">
                        <p class="fw-semibold mb-1 small text-truncate" title="{{ $t->nama }}">{{ $t->nama }}</p>
                        @php $avgT = round($t->ulasan_avg_rating ?? 0, 1) @endphp
                        <div class="stars-sm mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($avgT) ? '-fill' : '' }}"></i>
                            @endfor
                            <span class="text-muted" style="font-size:.72rem;">({{ $t->ulasan_count ?? 0 }})</span>
                        </div>
                        <div class="text-primary fw-bold small">{{ formatRupiah($t->harga_mulai) }}</div>
                    </div>
                    <div class="card-footer border-0 bg-white pt-0 pb-2 px-3">
                        <a href="{{ route('katalog.show', $t) }}" class="btn btn-outline-primary btn-sm w-100">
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
