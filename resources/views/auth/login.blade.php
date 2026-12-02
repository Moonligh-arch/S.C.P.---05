@extends('layouts.app')
@section('title', 'Masuk Akun')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="glass-panel p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2"
                     style="width:52px;height:52px;background:var(--sky-soft);color:var(--sky-accent);font-size:1.4rem;">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <h5 class="fw-bold text-ink mb-1">Masuk ke SCP-05</h5>
                <small class="text-ink-muted">Silakan masuk untuk melanjutkan aktivitas Anda</small>
            </div>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-ink-soft">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-ink-soft">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label small text-ink-muted">Ingat saya</label>
                </div>

                <button type="submit" class="btn-sky-pill w-100 justify-content-center py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </button>
            </form>

            <hr class="my-4" style="border-color: var(--glass-hairline);">

            <div class="text-center">
                <small class="text-ink-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: var(--sky-accent);">Daftar di sini</a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
