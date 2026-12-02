<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShippingMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MetodePengirimanController extends Controller
{
    public function index()
    {
        $shippingMethods = ShippingMethod::orderBy('service_name')->paginate(10);

        return view('admin.metode-pengiriman.index', compact('shippingMethods'));
    }

    public function create()
    {
        return view('admin.metode-pengiriman.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_name' => ['required', 'string', 'max:100', 'unique:shipping_methods,service_name'],
            'shipping_cost' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:365'],
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.unique' => 'Nama layanan tersebut sudah digunakan.',
            'shipping_cost.required' => 'Ongkos kirim wajib diisi.',
            'shipping_cost.min' => 'Ongkos kirim tidak boleh kurang dari nol.',
            'estimated_days.required' => 'Estimasi hari wajib diisi.',
            'estimated_days.min' => 'Estimasi minimal satu hari.',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        ShippingMethod::create($data);

        return redirect()->route('admin.metode-pengiriman.index')
            ->with('sukses', 'Layanan pengiriman berhasil ditambahkan.');
    }

    public function edit(ShippingMethod $shippingMethod)
    {
        return view('admin.metode-pengiriman.edit', compact('shippingMethod'));
    }

    public function update(Request $request, ShippingMethod $shippingMethod)
    {
        $data = $request->validate([
            'service_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('shipping_methods', 'service_name')->ignore($shippingMethod->id),
            ],
            'shipping_cost' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:365'],
        ], [
            'service_name.required' => 'Nama layanan wajib diisi.',
            'service_name.unique' => 'Nama layanan tersebut sudah digunakan.',
            'shipping_cost.required' => 'Ongkos kirim wajib diisi.',
            'shipping_cost.min' => 'Ongkos kirim tidak boleh kurang dari nol.',
            'estimated_days.required' => 'Estimasi hari wajib diisi.',
            'estimated_days.min' => 'Estimasi minimal satu hari.',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $shippingMethod->update($data);

        return redirect()->route('admin.metode-pengiriman.index')
            ->with('sukses', 'Layanan pengiriman berhasil diperbarui.');
    }

    public function destroy(ShippingMethod $shippingMethod)
    {
        $shippingMethod->delete();

        return redirect()->route('admin.metode-pengiriman.index')
            ->with('sukses', 'Layanan pengiriman berhasil dihapus.');
    }
}
