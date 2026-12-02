@extends('layouts.app')
@section('title', 'Tambah Layanan Pengiriman')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Layanan Pengiriman</h4>
    <a href="{{ route('admin.metode-pengiriman.index') }}" class="small text-decoration-none">Kembali ke daftar layanan</a>
</div>

<div class="card border shadow-sm">
    <div class="card-body">
        @include('admin.metode-pengiriman._form')
    </div>
</div>
@endsection
