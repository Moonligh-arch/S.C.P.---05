@extends('layouts.app')
@section('title', 'Tambah Spesifikasi — ' . $produk->nama)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">
        <i class="bi bi-plus-circle text-primary"></i>
        Tambah Spesifikasi — <span class="text-muted fw-normal">{{ $produk->nama }}</span>
    </h4>
    <a href="{{ route('admin.produk.show', $produk) }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.spesifikasi.store', $produk) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Spesifikasi <span class="text-danger">*</span></label>
                <input type="text" name="nama_spek" class="form-control @error('nama_spek') is-invalid @enderror"
                       placeholder="Contoh: Layar, Baterai, Prosesor, Kamera…"
                       value="{{ old('nama_spek') }}" autofocus>
                @error('nama_spek')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nilai Spesifikasi <span class="text-danger">*</span></label>
                <input type="text" name="nilai_spek" class="form-control @error('nilai_spek') is-invalid @enderror"
                       placeholder="Contoh: 6.7 inci AMOLED 120Hz"
                       value="{{ old('nilai_spek') }}">
                @error('nilai_spek')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Urutan Tampil</label>
                <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror"
                       placeholder="0" value="{{ old('urutan', 0) }}" min="0">
                <div class="form-text">Angka lebih kecil = tampil lebih awal.</div>
                @error('urutan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Simpan Spesifikasi
                </button>
                <a href="{{ route('admin.produk.show', $produk) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
