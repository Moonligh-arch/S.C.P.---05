@extends('layouts.app')
    @section('title', 'Masuk Akun')

    @section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 text-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-box-arrow-in-right text-primary"></i> Masuk ke SCP-05</h5>
                    <small class="text-muted">Silakan masuk untuk melanjutkan belanja</small>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label small text-muted">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-3">
                    <small class="text-muted">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar di sini</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
    @endsection