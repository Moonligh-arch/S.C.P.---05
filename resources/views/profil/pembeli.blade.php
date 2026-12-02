@extends('layouts.app')
@section('title', 'Profil Saya')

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
            <i class="bi bi-person-circle" style="color: var(--sky-accent);"></i> Profil Saya
        </h4>
        <small class="text-ink-muted">Kelola informasi akun, alamat pengiriman, dan keamanan kata sandi.</small>
    </div>
    <div class="d-flex gap-2">
        @if(Route::has('transaksi.index'))
            <a href="{{ route('transaksi.index') }}" class="btn-glass-pill py-2 px-3" style="font-size:.86rem;">
                <i class="bi bi-bag-check"></i> Riwayat Transaksi
            </a>
        @endif
        <a href="{{ route('katalog.index') }}" class="btn-sky-pill py-2 px-3" style="font-size:.86rem;">
            <i class="bi bi-phone"></i> Jelajahi Katalog
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="glass-panel p-4 text-center mb-4">
            <div class="avatar-circle-lg mb-3">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold text-ink mb-1">{{ $user->name }}</h5>
            <p class="text-ink-muted small mb-2">{{ $user->email }}</p>
            <span class="badge rounded-pill badge-soft-sky px-3 py-1 mb-3">Pembeli</span>

            <hr style="border-color: var(--glass-hairline);">

            <div class="text-start small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ink-muted">No. Telepon</span>
                    <span class="fw-semibold text-ink">{{ $user->telepon ?: '-' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-ink-muted">Status Alamat</span>
                    @if($user->punyaAlamatLengkap())
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Lengkap</span>
                    @else
                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">Belum Lengkap</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-ink-muted">Bergabung</span>
                    <span class="text-ink-soft">{{ $user->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>

        <div class="glass-panel p-4">
            <h6 class="fw-bold text-ink mb-3">
                <i class="bi bi-key me-1" style="color: var(--sky-accent);"></i> Ubah Password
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

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-ink-soft">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label small fw-semibold text-ink-soft">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn-glass-pill w-100 justify-content-center py-2" style="font-size:.88rem;">
                    <i class="bi bi-shield-lock"></i> Simpan Password Baru
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="glass-panel p-4 mb-4">
            <h6 class="fw-bold text-ink mb-3">
                <i class="bi bi-person-lines-fill me-1" style="color: var(--sky-accent);"></i> Informasi Akun
            </h6>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-ink-soft">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="email" class="form-label small fw-semibold text-ink-soft">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-5 mb-3">
                        <label for="telepon" class="form-label small fw-semibold text-ink-soft">No. WhatsApp / Telepon</label>
                        <input type="text" name="telepon" id="telepon"
                               class="form-control @error('telepon') is-invalid @enderror"
                               placeholder="08xxxxxxxxxx" value="{{ old('telepon', $user->telepon) }}">
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-sky-pill py-2 px-4" style="font-size:.88rem;">
                    <i class="bi bi-save"></i> Simpan Profil
                </button>
            </form>
        </div>

        <div class="glass-panel p-4">
            <h6 class="fw-bold text-ink mb-1">
                <i class="bi bi-geo-alt me-1" style="color: var(--sky-accent);"></i> Alamat Pengiriman Tersimpan
            </h6>
            <p class="text-ink-muted small mb-3">
                Alamat ini otomatis digunakan kembali saat Anda melakukan checkout pesanan smartphone.
            </p>

            <form action="{{ route('profil.alamat') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="alamat_pengiriman" class="form-label small fw-semibold text-ink-soft">Alamat Lengkap <span class="text-danger">*</span></label>
                    <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3"
                              class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                              placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required>{{ old('alamat_pengiriman', $user->alamat_pengiriman) }}</textarea>
                    @error('alamat_pengiriman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="kota" class="form-label small fw-semibold text-ink-soft">Kota / Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" name="kota" id="kota"
                               class="form-control @error('kota') is-invalid @enderror"
                               placeholder="Contoh: Jember" value="{{ old('kota', $user->kota) }}" required>
                        @error('kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="provinsi" class="form-label small fw-semibold text-ink-soft">Provinsi <span class="text-danger">*</span></label>
                        <input type="text" name="provinsi" id="provinsi"
                               class="form-control @error('provinsi') is-invalid @enderror"
                               placeholder="Contoh: Jawa Timur" value="{{ old('provinsi', $user->provinsi) }}" required>
                        @error('provinsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="kode_pos" class="form-label small fw-semibold text-ink-soft">Kode Pos <span class="text-danger">*</span></label>
                        <input type="text" name="kode_pos" id="kode_pos"
                               class="form-control @error('kode_pos') is-invalid @enderror"
                               placeholder="68121" value="{{ old('kode_pos', $user->kode_pos) }}" required>
                        @error('kode_pos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn-sky-pill py-2 px-4" style="font-size:.88rem;">
                    <i class="bi bi-save"></i> Simpan Alamat
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
