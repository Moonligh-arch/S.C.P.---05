@extends('layouts.app')
    @section('title', 'Profil Saya')

    @section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bi bi-person-circle text-primary"></i> Profil Saya</h4>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center p-4">
                    <div class="display-4 text-primary mb-2">
                        <i class="bi bi-person-bounding-box"></i>
                    </div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-2">{{ $user->email }}</p>
                    <span class="badge bg-primary mb-3">Pembeli</span>

                    <hr>

                    <div class="text-start small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">No. Telepon:</span>
                            <span class="fw-semibold">{{ $user->telepon ?: '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status Alamat:</span>
                            @if($user->punyaAlamatLengkap())
                                <span class="badge bg-success">Lengkap</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Lengkap</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Bergabung:</span>
                            <span>{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-key text-primary"></i> Ubah Password</h6>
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

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 8 karakter" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-shield-lock"></i> Simpan Password Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill text-primary"></i> Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-7 mb-3">
                                <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-5 mb-3">
                                <label for="telepon" class="form-label">No. WhatsApp / Telepon</label>
                                <input type="text" name="telepon" id="telepon"
                                       class="form-control @error('telepon') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx" value="{{ old('telepon', $user->telepon) }}">
                                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Profil
                        </button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-geo-alt text-primary"></i> Alamat Pengiriman Tersimpan</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">
                        Alamat ini akan dapat digunakan kembali secara otomatis saat melakukan checkout pesanan.
                    </p>

                    <form action="{{ route('profil.alamat') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3"
                                      class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                      placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required>{{ old('alamat_pengiriman',
                                      $user->alamat_pengiriman) }}</textarea>
                            @error('alamat_pengiriman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-5 mb-3">
                                <label for="kota" class="form-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                                <input type="text" name="kota" id="kota"
                                       class="form-control @error('kota') is-invalid @enderror"
                                       placeholder="Contoh: Jember" value="{{ old('kota', $user->kota) }}" required>
                                @error('kota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="provinsi" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <input type="text" name="provinsi" id="provinsi"
                                       class="form-control @error('provinsi') is-invalid @enderror"
                                       placeholder="Contoh: Jawa Timur" value="{{ old('provinsi', $user->provinsi) }}" required>
                                @error('provinsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="kode_pos" class="form-label">Kode Pos <span class="text-danger">*</span></label>
                                <input type="text" name="kode_pos" id="kode_pos"
                                       class="form-control @error('kode_pos') is-invalid @enderror"
                                       placeholder="68121" value="{{ old('kode_pos', $user->kode_pos) }}" required>
                                @error('kode_pos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Alamat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection