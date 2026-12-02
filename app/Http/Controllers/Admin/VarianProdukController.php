<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VarianProdukRequest;
use App\Models\Produk;
use App\Models\StockTransaction;
use App\Models\VarianProduk;
use Illuminate\Support\Facades\DB;

class VarianProdukController extends Controller
{
    public function index(Produk $produk)
    {
        $varian = $produk->varian()->orderBy('harga')->paginate(10);

        return view('admin.katalog.varian.index', compact('produk', 'varian'));
    }

    public function create(Produk $produk)
    {
        return view('admin.katalog.varian.create', compact('produk'));
    }

    public function store(VarianProdukRequest $request, Produk $produk)
    {
        DB::transaction(function () use ($request, $produk) {
            $varian = $produk->varian()->create($request->validated());

            if ($varian->stok > 0) {
                StockTransaction::create([
                    'varian_produk_id' => $varian->id,
                    'order_id' => null,
                    'type' => StockTransaction::TYPE_IN,
                    'quantity' => $varian->stok,
                    'notes' => 'Stok awal saat penambahan varian baru oleh Admin',
                ]);
            }
        });

        return redirect()->route('admin.produk.varian.index', $produk)
            ->with('sukses', 'Varian berhasil ditambahkan.');
    }

    public function edit(VarianProduk $varian)
    {
        $varian->load('produk');

        return view('admin.katalog.varian.edit', compact('varian'));
    }

    public function update(VarianProdukRequest $request, VarianProduk $varian)
    {
        DB::transaction(function () use ($request, $varian) {
            $locked = VarianProduk::whereKey($varian->id)->lockForUpdate()->firstOrFail();
            $stokLama = $locked->stok;
            $data = $request->validated();

            $locked->update($data);
            $selisih = $locked->stok - $stokLama;

            if ($selisih !== 0) {
                StockTransaction::create([
                    'varian_produk_id' => $locked->id,
                    'order_id' => null,
                    'type' => $selisih > 0 ? StockTransaction::TYPE_IN : StockTransaction::TYPE_OUT,
                    'quantity' => abs($selisih),
                    'notes' => ($selisih > 0 ? 'Penambahan stok oleh Admin' : 'Penyesuaian stok oleh Admin')
                        . ' (' . $stokLama . ' -> ' . $locked->stok . ')',
                ]);
            }
        });

        return redirect()->route('admin.produk.varian.index', $varian->produk_id)
            ->with('sukses', 'Varian berhasil diperbarui.');
    }

    public function destroy(VarianProduk $varian)
    {
        if (! $varian->bisaDihapus()) {
            return back()->with('gagal', 'Varian tidak bisa dihapus karena sudah pernah dipesan.');
        }

        $produkId = $varian->produk_id;
        $varian->delete();

        return redirect()->route('admin.produk.varian.index', $produkId)
            ->with('sukses', 'Varian berhasil dihapus.');
    }
}
