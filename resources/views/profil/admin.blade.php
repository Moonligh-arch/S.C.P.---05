@extends('layouts.app')
    @section('title', 'Profil & Dashboard Admin')

    @push('styles')
    <style>
        body { background-color: #f4f6fb; }
        .admin-banner {
            background: linear-gradient(135deg, #2b44d4 0%, #415fff 60%, #5b7cfa 100%);
            border-radius: 16px;
            color: #fff;
        }
        .admin-avatar {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .btn-mi {
            background-color: #ff6900;
            border-color: #ff6900;
            color: #fff;
            font-weight: 600;
        }
        .btn-mi:hover {
            background-color: #e55e00;
            border-color: #e55e00;
            color: #fff;
        }
        .stat-card {
            border-radius: 14px;
            transition: transform .18s ease;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .panel-card { border-radius: 14px; }
    </style>
    @endpush

    @section('content')
    <div class="admin-banner p-4 mb-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="admin-avatar">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div>
                <span class="badge bg-warning text-dark mb-1">Administrator</span>
                <h4 class="fw-bold mb-0">Halo, {{ $user->name }}!</h4>
                <small class="text-white-50">{{ $user->email }} &bull; Panel Profil & Ringkasan Toko</small>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-mi btn-sm px-3">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-light btn-sm px-3 fw-semibold text-dark">
                <i class="bi bi-phone"></i> Produk
            </a>
            <a href="{{ route('admin.merek.index') }}" class="btn btn-outline-light btn-sm px-3">
                <i class="bi bi-tags"></i> Merek
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: #eef2ff; color: #415fff;">
                        <i class="bi bi-phone"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Produk</div>
                        <h4 class="fw-bold mb-0">{{ $totalProduk }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: #fff3e8; color: #ff6900;">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Merek</div>
                        <h4 class="fw-bold mb-0">{{ $totalMerek }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: #ecfdf5; color: #10b981;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Unit Stok</div>
                        <h4 class="fw-bold mb-0">{{ $totalStok }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background: #f5f3ff; color: #7c3aed;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Akun Pembeli</div>
                        <h4 class="fw-bold mb-0">{{ $totalPembeli }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm panel-card h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-exclamation-circle text-warning me-1"></i> Pantauan Stok Menipis
                    </h6>
                    <span class="badge rounded-pill bg-warning text-dark">{{ $stokMenipis->count() }} Varian</span>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($stokMenipis as $v)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-3">
                                <div>
                                    <div class="fw-semibold small">{{ $v->produk->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $v->ram }} / {{ $v->penyimpanan }} &bull; {{ $v->warna }}</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if($v->stok === 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Sisa {{ $v->stok }}</span>
                                    @endif
                                    <a href="{{ route('admin.produk.varian.index', $v->produk_id) }}"
                                       class="btn btn-sm btn-outline-secondary py-0 px-2" title="Atur Stok">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                <i class="bi bi-check-circle text-success fs-4 d-block mb-1"></i>
                                Semua stok varian masih aman.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm panel-card mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0" style="color: #415fff;">
                        <i class="bi bi-person-gear me-1"></i> Informasi Akun Admin
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Admin <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="telepon" class="form-label">No. WhatsApp / Telepon</label>
                                <input type="text" name="telepon" id="telepon"
                                       class="form-control @error('telepon') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx" value="{{ old('telepon', $user->telepon) }}">
                                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Admin <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary" style="background-color: #415fff; border-color: #415fff;">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm panel-card">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0" style="color: #ff6900;">
                        <i class="bi bi-shield-lock me-1"></i> Ubah Password Admin
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profil.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Lama <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" id="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimal 8 karakter" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-mi">
                            <i class="bi bi-key"></i> Perbarui Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection