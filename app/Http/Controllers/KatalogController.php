<?php

namespace App\Http\Controllers;

use App\Enums\KategoriProduk;
use App\Models\Merek;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Halaman katalog publik: grid produk dengan pencarian, filter merek & kategori, dan pagination.
     */
    public function index(Request $request)
    {
        $cari     = $request->query('cari');
        $merekId  = $request->query('merek');
        $kategori = $request->query('kategori');
        $sort     = $request->query('sort', 'terbaru'); // terbaru | harga_asc | harga_desc | nama_asc

        $validKategori = $kategori ? KategoriProduk::tryFrom($kategori) : null;

        $query = Produk::with('merek')
            ->withMin('varian', 'harga')
            ->withMax('varian', 'harga')
            ->withSum('varian', 'stok')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->when($cari, fn ($q, $v) => $q->where('nama', 'like', "%{$v}%"))
            ->when($merekId, fn ($q, $v) => $q->where('merek_id', $v))
            ->when($validKategori, fn ($q, $v) => $q->where('kategori', $v->value));

        // Sort
        match ($sort) {
            'harga_asc'  => $query->orderBy('varian_min_harga', 'asc'),
            'harga_desc' => $query->orderByRaw('varian_min_harga DESC NULLS LAST'),
            'nama_asc'   => $query->orderBy('nama', 'asc'),
            default      => $query->orderByDesc('created_at'),
        };

        $produk      = $query->paginate(12)->withQueryString();
        $merekList   = Merek::orderBy('nama')->get();
        $kategoriList = KategoriProduk::cases();

        // Statistik cepat untuk banner
        $totalProduk = Produk::count();
        $totalMerek  = Merek::count();

        return view('katalog.index', compact(
            'produk',
            'merekList',
            'kategoriList',
            'cari',
            'merekId',
            'kategori',
            'sort',
            'totalProduk',
            'totalMerek'
        ));
    }

    /**
     * Halaman detail produk publik: gambar, deskripsi, spesifikasi, varian, ulasan, & produk terkait.
     */
    public function show(Produk $produk)
    {
        $produk->load([
            'merek',
            'varian'      => fn ($q) => $q->orderBy('harga'),
            'spesifikasi' => fn ($q) => $q->orderBy('urutan'),
            'ulasan.user',
        ]);

        // Rating rata-rata
        $ratingRata   = round($produk->ulasan->avg('rating') ?? 0, 1);
        $jumlahUlasan = $produk->ulasan->count();

        // Distribusi rating (5 bintang ke bawah)
        $distribusiRating = collect(range(5, 1))->mapWithKeys(fn ($r) => [
            $r => $produk->ulasan->where('rating', $r)->count(),
        ]);

        // Produk terkait (merek sama, kecuali diri sendiri)
        $produkTerkait = Produk::with('merek')
            ->withMin('varian', 'harga')
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('merek_id', $produk->merek_id)
            ->where('id', '!=', $produk->id)
            ->limit(4)
            ->get();

        return view('katalog.show', compact(
            'produk',
            'ratingRata',
            'jumlahUlasan',
            'distribusiRating',
            'produkTerkait'
        ));
    }
}
