<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlamatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alamat_pengiriman' => 'required|string|max:500',
            'kota' => 'required|string|max:100',
            'provinsi' => 'required|string|max:100',
            'kode_pos' => 'required|string|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'alamat_pengiriman.required' => 'Alamat lengkap wajib diisi!',
            'kota.required' => 'Nama kota/kabupaten wajib diisi!',
            'provinsi.required' => 'Nama provinsi wajib diisi!',
            'kode_pos.required' => 'Kode pos wajib diisi!',
            'kode_pos.max' => 'Kode pos maksimal 10 karakter!',
        ];
    }
}
