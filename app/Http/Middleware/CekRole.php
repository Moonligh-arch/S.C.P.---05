<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware sederhana untuk cek role pengguna.
 * TODO: ganti dengan middleware dari modul Profil jika sudah ada.
 */
class CekRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if ($role === User::ROLE_PEMBELI && $user?->isKurir()) {
            return redirect()
                ->route('kurir.pengiriman.index')
                ->with('gagal', 'Akun kurir tidak diizinkan melakukan transaksi. Gunakan menu Status Pengiriman.');
        }

        if (! $user || $user->role !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
