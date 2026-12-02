@extends('layouts.app')
@section('title', 'Daftar Akun')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-6">
        <div class="glass-panel p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2"
                     style="width:52px;height:52px;background:var(--sky-soft);color:var(--sky-accent);font-size:1.4rem;">
                    <i class="bi bi-person-plus"></i>
                </div>
                <h5 class="fw-bold text-ink mb-1">Daftar Akun Pembeli</h5>
                <small class="text-ink-muted">Buat akun baru untuk mulai memesan smartphone pilihan Anda</small>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold text-ink-soft">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label for="email" class="form-label small fw-semibold text-ink-soft">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com" value="{{ old('email') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-5 mb-3">
                        <label for="telepon" class="form-label small fw-semibold text-ink-soft">No. WhatsApp / Telepon</label>
                        <input type="text" name="telepon" id="telepon"
                               class="form-control @error('telepon') is-invalid @enderror"
                               placeholder="08xxxxxxxxxx" value="{{ old('telepon') }}">
                        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label small fw-semibold text-ink-soft">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold text-ink-soft">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn-sky-pill w-100 justify-content-center py-2">
                    <i class="bi bi-check-lg"></i> Buat Akun
                </button>
            </form>

            <hr class="my-4" style="border-color: var(--glass-hairline);">

            <div class="text-center">
                <small class="text-ink-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: var(--sky-accent);">Masuk di sini</a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
