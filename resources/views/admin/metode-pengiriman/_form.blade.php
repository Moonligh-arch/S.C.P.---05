@php($isEdit = isset($shippingMethod))
<form action="{{ $isEdit ? route('admin.metode-pengiriman.update', $shippingMethod) : route('admin.metode-pengiriman.store') }}"
      method="POST">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="service_name" class="form-label fw-semibold">Layanan Ekspedisi</label>
        <input id="service_name" name="service_name" type="text"
               class="form-control @error('service_name') is-invalid @enderror"
               value="{{ old('service_name', $shippingMethod->service_name ?? '') }}"
               maxlength="100" required>
        @error('service_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="shipping_cost" class="form-label fw-semibold">Ongkos Kirim (Rp)</label>
        <input id="shipping_cost" name="shipping_cost" type="number" min="0" step="0.01"
               class="form-control @error('shipping_cost') is-invalid @enderror"
               value="{{ old('shipping_cost', $shippingMethod->shipping_cost ?? '') }}" required>
        @error('shipping_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="estimated_days" class="form-label fw-semibold">Estimasi Pengiriman (hari)</label>
        <input id="estimated_days" name="estimated_days" type="number" min="1" max="365"
               class="form-control @error('estimated_days') is-invalid @enderror"
               value="{{ old('estimated_days', $shippingMethod->estimated_days ?? '') }}" required>
        @error('estimated_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
               {{ old('is_active', $shippingMethod->is_active ?? true) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">Tersedia untuk dipilih saat checkout</label>
    </div>

    <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Layanan' }}</button>
    <a href="{{ route('admin.metode-pengiriman.index') }}" class="btn btn-light border">Batal</a>
</form>
