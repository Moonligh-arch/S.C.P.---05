@extends('layouts.app')
@section('title', 'Profil Kurir')

@push('styles')
<style>
    .avatar-circle-lg {
        width: 72px;
        height: 72px;
        border-radius: 22px;
        background: var(--sky-soft);
        border: 1px solid rgba(14, 165, 233, 0.25);
        color: var(--sky-accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.9rem;
        font-weight: 700;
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
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold text-ink mb-0">
            <i class="bi bi-truck" style="color: var(--sky-accent);"></i> Profil Kurir
        </h4>
        <small class="text-ink-muted">Ringkasan tugas pengantaran paket dan pengaturan akun kurir.</small>
    </div>
    @if(Route::has('kurir.pengiriman.index'))
        <a href="{{ route('kurir.pengiriman.index') }}" class="btn-sky-pill py-2 px-3" style="font-size:.86rem;">
            <i class="bi bi-box-seam"></i> Daftar Pengiriman Paket
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="hero-mini-card">
            <div class="text-ink-muted small">Total Paket Ditugaskan</div>
            <h4 class="fw-bold text-ink mb-0">{{ $totalTugas }}</h4>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="hero-mini-card">
            <div class="text-ink-muted small">Sedang Dalam Pengiriman</div>
            <h4 class="fw-bold mb-0" style="color: var(--sky-accent);">{{ $sedangDikirim }}</h4>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="hero-mini-card">
            <div class="text-ink-muted small">Selesai Diantar</div>
            <h4 class="fw-bold text-success mb-0">{{ $selesaiDikirim }}</h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="glass-panel p-4 text-center h-100">
            <div class="avatar-circle-lg mb-3">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold text-ink mb-1">{{ $user->name }}</h5>
            <p class="text-ink-muted small mb-2">{{ $user->email }}</p>
            <span class="badge rounded-pill badge-soft-sky px-3 py-1 mb-3">Kurir Pengiriman</span>

            <hr style="border-color: var(--glass-hairline);">

            <div class="text-start small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ink-muted">No. Telepon</span>
                    <span class="fw-semibold text-ink">{{ $user->telepon ?: '-' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-ink-muted">Terdaftar Sejak</span>
                    <span class="text-ink-soft">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="glass-panel p-4 mb-4">
            <h6 class="fw-bold text-ink mb-3">
                <i class="bi bi-person-lines-fill me-1" style="color: var(--sky-accent);"></i> Informasi Akun Kurir
            </h6>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label small fw-semibold text-ink-soft">Nama Kurir <span class="text-danger">*</span></label>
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
                    <label for="email" class="form-label small fw-semibold text-ink-soft">Alamat Email <span class="text-danger">*</span></label>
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
                <i class="bi bi-shield-lock me-1" style="color: var(--sky-accent);"></i> Ubah Password Kurir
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
