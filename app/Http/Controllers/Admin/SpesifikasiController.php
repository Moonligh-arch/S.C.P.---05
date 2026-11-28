<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\SpesifikasiProduk;
use Illuminate\Http\Request;

class SpesifikasiController extends Controller
{
    /**
     * Form tambah spesifikasi (di dalam halaman produk).
     */
    public function create(Produk $produk)
    {
        return view('admin.katalog.spesifikasi.create', compact('produk'));
    }

    /**
     * Simpan spesifikasi baru.
     */
    public function store(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_spek'  => ['required', 'string', 'max:150'],
            'nilai_spek' => ['required', 'string', 'max:255'],
            'urutan'     => ['nullable', 'integer', 'min:0'],
        ]);

        $data['produk_id'] = $produk->id;
        $data['urutan']    = $data['urutan'] ?? 0;

        SpesifikasiProduk::create($data);

        return redirect()
            ->route('admin.produk.show', $produk)
            ->with('sukses', 'Spesifikasi berhasil ditambahkan.');
    }

    /**
     * Form edit spesifikasi.
     */
    public function edit(SpesifikasiProduk $spesifikasi)
    {
        $produk = $spesifikasi->produk;
        return view('admin.katalog.spesifikasi.edit', compact('spesifikasi', 'produk'));
    }

    /**
     * Update spesifikasi.
     */
    public function update(Request $request, SpesifikasiProduk $spesifikasi)
    {
        $data = $request->validate([
            'nama_spek'  => ['required', 'string', 'max:150'],
            'nilai_spek' => ['required', 'string', 'max:255'],
            'urutan'     => ['nullable', 'integer', 'min:0'],
        ]);

        $spesifikasi->update($data);

        return redirect()
            ->route('admin.produk.show', $spesifikasi->produk_id)
            ->with('sukses', 'Spesifikasi berhasil diperbarui.');
    }

    /**
     * Hapus spesifikasi.
     */
    public function destroy(SpesifikasiProduk $spesifikasi)
    {
        $produkId = $spesifikasi->produk_id;
        $spesifikasi->delete();

        return redirect()
            ->route('admin.produk.show', $produkId)
            ->with('sukses', 'Spesifikasi berhasil dihapus.');
    }
}
