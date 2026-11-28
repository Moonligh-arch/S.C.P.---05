@extends('layouts.app')
@section('title', 'Detail Produk (Admin) — ' . $produk->nama)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-eye text-primary"></i> Detail Produk: {{ $produk->nama }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('katalog.show', $produk) }}" class="btn btn-outline-info btn-sm" target="_blank">
            <i class="bi bi-box-arrow-up-right"></i> Lihat di Katalog
        </a>
        <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i> Ubah Produk
        </a>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- ===== Kolom Kiri: Gambar & Info Singkat ===== --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-3">
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama }}"
                 class="card-img-top p-3" style="max-height:280px;object-fit:contain;">
            <div class="card-body border-top">
                <span class="badge bg-secondary mb-2">{{ $produk->kategori->label() }}</span>
                <h5 class="card-title fw-bold">{{ $produk->nama }}</h5>
                <p class="text-muted mb-1">Merek: <strong>{{ $produk->merek->nama }}</strong></p>
                <p class="text-muted mb-1">Total Stok: <strong>{{ $produk->total_stok }} unit</strong></p>
                <p class="text-muted mb-0">
                    Mulai dari: <strong class="text-primary">{{ formatRupiah($produk->harga_mulai) }}</strong>
                </p>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-card-text text-primary"></i> Deskripsi</h5>
            </div>
            <div class="card-body">
                @if($produk->deskripsi)
                    <div class="p-3 bg-light rounded text-break small" style="line-height:1.7;">
                        {!! nl2br(e($produk->deskripsi)) !!}
                    </div>
                @else
                    <p class="text-muted fst-italic mb-0">Belum ada deskripsi.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== Kolom Kanan: Spesifikasi & Varian ===== --}}
    <div class="col-md-8">

        {{-- ---- SPESIFIKASI TEKNIS ---- --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-check text-info"></i> Spesifikasi Teknis ({{ $produk->spesifikasi->count() }})</h5>
                <a href="{{ route('admin.spesifikasi.create', $produk) }}" class="btn btn-info btn-sm text-white">
                    <i class="bi bi-plus-lg"></i> Tambah Spek
                </a>
            </div>
            <div class="card-body p-0">
                @if($produk->spesifikasi->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama Spesifikasi</th>
                                    <th>Nilai</th>
                                    <th class="text-center" style="width:100px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produk->spesifikasi as $spek)
                                    <tr>
                                        <td class="text-muted small">{{ $spek->urutan }}</td>
                                        <td class="fw-semibold">{{ $spek->nama_spek }}</td>
                                        <td class="small">{{ $spek->nilai_spek }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.spesifikasi.edit', $spek) }}"
                                               class="btn btn-warning btn-sm" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.spesifikasi.destroy', $spek) }}"
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus spesifikasi {{ $spek->nama_spek }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-list-ul fs-3"></i>
                        <p class="mt-2 mb-0 small">Belum ada spesifikasi teknis. Klik "Tambah Spek" untuk menambahkan.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- ---- DAFTAR VARIAN ---- --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-collection text-success"></i> Varian Produk ({{ $produk->varian->count() }})</h5>
                <a href="{{ route('admin.produk.varian.create', $produk) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Varian
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>RAM</th>
                                <th>Penyimpanan</th>
                                <th>Warna</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-center" style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk->varian as $v)
                                <tr>
                                    <td>{{ $v->ram }}</td>
                                    <td>{{ $v->penyimpanan }}</td>
                                    <td>{{ $v->warna }}</td>
                                    <td class="fw-semibold text-primary">{{ formatRupiah($v->harga) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $v->badge_stok }}">
                                            {{ $v->label_stok }} ({{ $v->stok }})
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.varian.edit', $v) }}"
                                           class="btn btn-warning btn-sm" title="Ubah Varian">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.varian.destroy', $v) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin hapus varian {{ $v->label }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada varian untuk produk ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
