@extends('layouts.app')
@section('title', 'Kelola Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold text-ink mb-0">
        <i class="bi bi-phone" style="color: var(--sky-accent);"></i> Kelola Produk
    </h4>
    <a href="{{ route('admin.produk.create') }}" class="btn-sky-pill py-2 px-3" style="font-size:.86rem;">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<div class="glass-panel p-3 mb-3">
    <form method="GET">
        <div class="input-group input-group-sm" style="max-width:380px;">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama produk..." value="{{ $cari }}">
            <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
            @if($cari)
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-danger"><i class="bi bi-x"></i></a>
            @endif
        </div>
    </form>
</div>

<div class="glass-panel p-0 overflow-hidden mb-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:55px">#</th>
                    <th style="width:70px">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Merek</th>
                    <th>Kategori</th>
                    <th class="text-center">Total Varian</th>
                    <th class="text-center">Total Stok</th>
                    <th style="width:190px" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $i => $p)
                    @php $totalStok = (int) ($p->varian_sum_stok ?? 0); @endphp
                    <tr>
                        <td class="text-ink-muted small">{{ $produk->firstItem() + $i }}</td>
                        <td>
                            <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" class="rounded border bg-white p-1"
                                 style="width:50px;height:50px;object-fit:contain;">
                        </td>
                        <td class="fw-semibold text-ink">{{ $p->nama }}</td>
                        <td>{{ $p->merek->nama }}</td>
                        <td><span class="badge rounded-pill bg-secondary">{{ $p->kategori->label() }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('admin.produk.varian.index', $p) }}"
                               class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none px-3 py-2">
                                {{ $p->varian_count }} varian
                            </a>
                        </td>
                        <td class="text-center">
                            @if($totalStok === 0)
                                <span class="badge rounded-pill bg-danger px-3 py-2">Habis (0 unit)</span>
                            @elseif($totalStok <= 5)
                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2">Menipis ({{ $totalStok }} unit)</span>
                            @else
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    {{ $totalStok }} unit
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.produk.show', $p) }}" class="btn btn-info btn-sm text-white" title="Detail & Stok">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-warning btn-sm" title="Ubah">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.produk.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus produk {{ $p->nama }}? Semua varian produk ini juga akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-ink-muted py-4">Belum ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $produk->links() }}
@endsection
