<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlamatRequest;
use App\Http\Requests\ProfilRequest;
use App\Models\Merek;
use App\Models\Produk;
use App\Models\User;
use App\Models\VarianProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                ->take(5)
                ->get();

            return view('profil.admin', compact(
                'user',
                'totalProduk',
                'totalMerek',
                'totalStok',
                'totalPembeli',
                'stokMenipis'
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
}
