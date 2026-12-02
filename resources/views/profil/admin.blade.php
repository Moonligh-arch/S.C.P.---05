@extends('layouts.app')
@section('title', 'Profil & Dashboard Admin')

@push('styles')
<style>
    .profil-hero {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.88) 0%, rgba(224, 242, 254, 0.65) 100%);
    }
    .avatar-frosted {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: var(--sky-soft);
        border: 1px solid rgba(14, 165, 233, 0.25);
        color: var(--sky-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .stat-icon-soft {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .produk-stok-group {
        background: rgba(255, 255, 255, 0.66);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 16px 18px;
        transition: background .2s ease;
    }
    .produk-stok-group:hover {
        background: rgba(255, 255, 255, 0.92);
    }
    .produk-thumb-sm {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid var(--glass-border);
        object-fit: contain;
        padding: 4px;
    }
    .varian-stok-row {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-radius: 12px;
        padding: 10px 14px;
    }
    .badge-soft-sky {
        background: var(--sky-soft);
        color: var(--sky-accent);
        border: 1px solid rgba(14, 165, 233, 0.22);
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="glass-panel profil-hero p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="d-flex align-items-center gap-3">
        <div class="avatar-frosted">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>
        <div>
            <span class="badge rounded-pill badge-soft-sky mb-1">Administrator</span>
            <h4 class="fw-bold text-ink mb-0">Halo, {{ $user->name }}</h4>
            <small class="text-ink-muted">{{ $user->email }} &bull; Panel Profil, Stok &amp; Ringkasan Toko</small>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.produk.create') }}" class="btn-sky-pill py-2 px-3" style="font-size:.86rem;">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
        <a href="{{ route('admin.produk.index') }}" class="btn-glass-pill py-2 px-3" style="font-size:.86rem;">
            <i class="bi bi-phone"></i> Kelola Produk
        </a>
        <a href="{{ route('admin.merek.index') }}" class="btn-glass-pill py-2 px-3" style="font-size:.86rem;">
            <i class="bi bi-tags"></i> Merek
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="hero-mini-card d-flex align-items-center gap-3">
            <div class="stat-icon-soft" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                <i class="bi bi-phone"></i>
            </div>
            <div>
                <div class="text-ink-muted small">Total Produk</div>
                <h4 class="fw-bold text-ink mb-0">{{ $totalProduk }}</h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="hero-mini-card d-flex align-items-center gap-3">
            <div class="stat-icon-soft" style="background: rgba(99, 102, 241, 0.10); color: #4f46e5;">
                <i class="bi bi-tags"></i>
            </div>
            <div>
                <div class="text-ink-muted small">Total Merek</div>
                <h4 class="fw-bold text-ink mb-0">{{ $totalMerek }}</h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="hero-mini-card d-flex align-items-center gap-3">
            <div class="stat-icon-soft" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div class="text-ink-muted small">Total Unit Stok</div>
                <h4 class="fw-bold text-ink mb-0">{{ $totalStok }}</h4>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="hero-mini-card d-flex align-items-center gap-3">
            <div class="stat-icon-soft" style="background: rgba(100, 116, 139, 0.12); color: #334155;">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-ink-muted small">Akun Pembeli</div>
                <h4 class="fw-bold text-ink mb-0">{{ $totalPembeli }}</h4>
            </div>
        </div>
    </div>
</div>

<div id="kelola-stok" class="glass-panel p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold text-ink mb-1">
                <i class="bi bi-boxes" style="color: var(--sky-accent);"></i> Kelola Stok Produk &amp; Varian
            </h5>
            <p class="text-ink-muted small mb-0">
                Stok produk dihitung otomatis dari seluruh variannya. Tambah atau atur stok tiap varian langsung dari panel ini.
            </p>
        </div>
        <span class="badge rounded-pill badge-soft-sky px-3 py-2">
            {{ $daftarProdukStok->count() }} Produk &bull; {{ $totalStok }} Total Unit
        </span>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($daftarProdukStok as $p)
            @php $stokProduk = (int) ($p->varian_sum_stok ?? 0); @endphp
            <div class="produk-stok-group">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" class="produk-thumb-sm">
                        <div>
                            <div class="fw-bold text-ink">{{ $p->nama }}</div>
                            <small class="text-ink-muted">
                                {{ $p->merek->nama }} &bull; {{ $p->kategori->label() }} &bull; {{ $p->varian->count() }} varian
                            </small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        @if($stokProduk === 0)
                            <span class="badge rounded-pill bg-danger px-3 py-2">
                                <i class="bi bi-x-circle"></i> Stok Produk Habis (0 unit)
                            </span>
                        @elseif($stokProduk <= 5)
                            <span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                <i class="bi bi-exclamation-triangle"></i> Total Stok: {{ $stokProduk }} unit
                            </span>
                        @else
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                <i class="bi bi-check-circle"></i> Total Stok: {{ $stokProduk }} unit
                            </span>
                        @endif
                        <a href="{{ route('admin.produk.varian.create', $p) }}" class="btn-glass-pill py-1 px-3" style="font-size:.8rem;">
                            <i class="bi bi-plus-lg"></i> Varian
                        </a>
                    </div>
                </div>

                @if($p->varian->isEmpty())
                    <div class="small text-ink-muted ps-1 pt-1">
                        Belum ada varian pada produk ini. Tambahkan varian terlebih dahulu untuk mengisi stok.
                    </div>
                @else
                    <div class="d-flex flex-column gap-2 mt-2">
                        @foreach($p->varian as $v)
                            <div class="varian-stok-row d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="fw-semibold text-ink small">{{ $v->ram }} / {{ $v->penyimpanan }}</span>
                                    <span class="badge rounded-pill bg-light text-dark border ms-1" style="font-size:.72rem;">{{ $v->warna }}</span>
                                    <span class="text-ink-muted small ms-2">{{ formatRupiah($v->harga) }}</span>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge rounded-pill bg-{{ $v->badge_stok }} {{ $v->badge_stok === 'warning' ? 'text-dark' : '' }}">
                                        {{ $v->label_stok }}: {{ $v->stok }} unit
                                    </span>

                                    <form action="{{ route('profil.stok.update', $v) }}" method="POST" class="d-flex align-items-center gap-1">
                                        @csrf
                                        @method('PUT')
                                        <select name="mode" class="form-select form-select-sm" style="width: 112px; font-size:.8rem;">
                                            <option value="tambah">+ Tambah</option>
                                            <option value="set">= Set Stok</option>
                                        </select>
                                        <input type="number" name="jumlah" min="0" value="5"
                                               class="form-control form-control-sm text-center" style="width: 72px; font-size:.8rem;" required>
                                        <button type="submit" class="btn-sky-pill py-1 px-3" style="font-size:.78rem;">
                                            Simpan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center text-ink-muted py-4">
                Belum ada produk di katalog.
            </div>
        @endforelse
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass-panel p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-ink mb-0">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i> Pantauan Stok Menipis / Habis
                </h6>
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                    {{ $stokMenipis->count() }} Varian
                </span>
            </div>

            <div class="d-flex flex-column gap-2">
                @forelse($stokMenipis as $v)
                    <div class="varian-stok-row d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-semibold text-ink small">{{ $v->produk->nama ?? '-' }}</div>
                            <small class="text-ink-muted">{{ $v->ram }} / {{ $v->penyimpanan }} &bull; {{ $v->warna }}</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($v->stok === 0)
                                <span class="badge rounded-pill bg-danger">Habis (0)</span>
                            @else
                                <span class="badge rounded-pill bg-warning text-dark">Sisa {{ $v->stok }}</span>
                            @endif
                            <a href="{{ route('admin.varian.edit', $v) }}" class="btn-glass-pill py-1 px-2" style="font-size:.76rem;" title="Edit Varian">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-ink-muted py-4">
                        <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                        Semua stok varian berada di batas aman.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="glass-panel p-4 mb-4">
            <h6 class="fw-bold text-ink mb-3">
                <i class="bi bi-person-gear me-1" style="color: var(--sky-accent);"></i> Informasi Akun Admin
            </h6>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label small fw-semibold text-ink-soft">Nama Admin <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="telepon" class="form-label small fw-semibold text-ink-soft">No. WhatsApp / Telepon</label>
                        <input type="text" name="telepon" id="telepon"
                               class="form-control @error('telepon') is-invalid @enderror"
                               placeholder="08xxxxxxxxxx" value="{{ old('telepon', $user->telepon) }}">
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-ink-soft">Email Admin <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn-sky-pill py-2 px-4" style="font-size:.88rem;">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>

        <div class="glass-panel p-4">
            <h6 class="fw-bold text-ink mb-3">
                <i class="bi bi-shield-lock me-1" style="color: var(--sky-accent);"></i> Ubah Password Admin
            </h6>
            <form action="{{ route('profil.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-semibold text-ink-soft">Password Lama <span class="text-danger">*</span></label>
                    <input type="password" name="current_password" id="current_password"
                           class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label small fw-semibold text-ink-soft">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password_confirmation" class="form-label small fw-semibold text-ink-soft">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn-glass-pill py-2 px-4" style="font-size:.88rem;">
                    <i class="bi bi-key"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
