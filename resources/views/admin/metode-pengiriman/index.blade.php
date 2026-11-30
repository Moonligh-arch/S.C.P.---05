@extends('layouts.app')
@section('title', 'Kelola Pengiriman')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-truck text-primary"></i> Kelola Pengiriman</h4>
        <div class="text-muted small">Atur pilihan ekspedisi, ongkos kirim, dan estimasi.</div>
    </div>
    <a href="{{ route('admin.metode-pengiriman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
    </a>
</div>

<div class="card border shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Layanan Ekspedisi</th>
                    <th>Ongkos Kirim</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shippingMethods as $shippingMethod)
                    <tr>
                        <td class="fw-semibold">{{ $shippingMethod->service_name }}</td>
                        <td>{{ formatRupiah($shippingMethod->shipping_cost) }}</td>
                        <td>{{ $shippingMethod->estimated_days }} hari</td>
                        <td>
                            <span class="badge bg-{{ $shippingMethod->is_active ? 'success' : 'secondary' }}">
                                {{ $shippingMethod->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.metode-pengiriman.edit', $shippingMethod) }}"
                                   class="btn btn-outline-primary btn-sm">Edit</a>
                                <form action="{{ route('admin.metode-pengiriman.destroy', $shippingMethod) }}" method="POST"
                                      onsubmit="return confirm('Hapus layanan pengiriman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">Belum ada pilihan pengiriman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $shippingMethods->links() }}</div>
@endsection
