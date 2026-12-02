<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlamatRequest;
use App\Http\Requests\ProfilRequest;
use App\Models\Merek;
use App\Models\Produk;
use App\Models\Shipment;
use App\Models\StockTransaction;
use App\Models\User;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());

        if ($user->isAdmin()) {
            $totalProduk = Produk::count();
            $totalMerek = Merek::count();
            $totalStok = VarianProduk::sum('stok');
            $totalPembeli = User::where('role', User::ROLE_PEMBELI)->count();

            $stokMenipis = VarianProduk::with('produk')
                ->where('stok', '<=', 5)
                ->orderBy('stok')
                ->take(8)
                ->get();

            $daftarProdukStok = Produk::with([
                'merek',
                'varian' => fn ($q) => $q->orderBy('harga'),
            ])
                ->withSum('varian', 'stok')
                ->orderBy('nama')
                ->get();

            return view('profil.admin', compact(
                'user',
                'totalProduk',
                'totalMerek',
                'totalStok',
                'totalPembeli',
                'stokMenipis',
                'daftarProdukStok'
            ));
        }

        if ($user->isKurir()) {
            $totalTugas = Shipment::where('courier_user_id', $user->id)->count();
            $sedangDikirim = Shipment::where('courier_user_id', $user->id)
                ->where('status', '!=', Shipment::STATUS_DELIVERED)
                ->count();
            $selesaiDikirim = Shipment::where('courier_user_id', $user->id)
                ->where('status', Shipment::STATUS_DELIVERED)
                ->count();

            return view('profil.kurir', compact(
                'user',
                'totalTugas',
                'sedangDikirim',
                'selesaiDikirim'
            ));
        }

        return view('profil.pembeli', compact('user'));
    }

    public function updateProfil(ProfilRequest $request)
    {
        $user = User::findOrFail(Auth::id());
        $user->update($request->validated());

        return back()->with('sukses', 'Informasi profil berhasil diperbarui.');
    }

    public function updateAlamat(AlamatRequest $request)
    {
        $user = User::findOrFail(Auth::id());
        abort_unless($user->isPembeli(), 403);

        $user->update($request->validated());

        return back()->with('sukses', 'Alamat pengiriman berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi!',
            'current_password.current_password' => 'Password lama tidak sesuai!',
            'password.required' => 'Password baru wajib diisi!',
            'password.min' => 'Password baru minimal 8 karakter!',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok!',
        ]);

        $user = User::findOrFail(Auth::id());
        $user->update([
            'password' => $request->password,
        ]);

        return back()->with('sukses', 'Password berhasil diubah.');
    }

    public function updateStok(Request $request, VarianProduk $varian)
    {
        $data = $request->validate([
            'mode' => 'required|in:tambah,set',
            'jumlah' => 'required|integer|min:0|max:100000',
        ], [
            'mode.required' => 'Pilih mode perubahan stok.',
            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.integer' => 'Jumlah stok harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah stok tidak boleh negatif.',
        ]);

        DB::transaction(function () use ($varian, $data) {
            $locked = VarianProduk::with('produk')->whereKey($varian->id)->lockForUpdate()->firstOrFail();
            $stokLama = $locked->stok;
            $stokBaru = $data['mode'] === 'tambah'
                ? $stokLama + (int) $data['jumlah']
                : (int) $data['jumlah'];

            $selisih = $stokBaru - $stokLama;
            if ($selisih === 0) {
                return;
            }

            $locked->update(['stok' => $stokBaru]);

            StockTransaction::create([
                'varian_produk_id' => $locked->id,
                'order_id' => null,
                'type' => $selisih > 0 ? StockTransaction::TYPE_IN : StockTransaction::TYPE_OUT,
                'quantity' => abs($selisih),
                'notes' => ($selisih > 0 ? 'Penambahan stok oleh Admin' : 'Penyesuaian stok oleh Admin')
                    . ' (' . $stokLama . ' -> ' . $stokBaru . ')',
            ]);
        });

        $varian->load('produk');

        return redirect()->to(route('profil.index') . '#kelola-stok')
            ->with('sukses', 'Stok ' . ($varian->produk->nama ?? 'produk') . ' (' . $varian->label . ') berhasil diperbarui.');
    }
}
