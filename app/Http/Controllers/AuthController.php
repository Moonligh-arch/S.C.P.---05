<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',
            'password.required' => 'Password wajib diisi!',
        ]);

        if (Auth::attempt($kredensial, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = User::findOrFail(Auth::id());

            if ($user->isAdmin()) {
                return redirect()->intended(route('profil.index'))
                    ->with('sukses', 'Selamat datang kembali, Admin!');
            }

            if ($user->isKurir()) {
                return redirect()->intended(route('kurir.pengiriman.index'))
                    ->with('sukses', 'Selamat datang, Kurir!');
            }

            return redirect()->intended(route('katalog.index'))
                ->with('sukses', 'Berhasil login!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    public function formRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['role'] = User::ROLE_PEMBELI;

        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog.index')
            ->with('sukses', 'Akun berhasil dibuat! Selamat berbelanja.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog.index')
            ->with('sukses', 'Anda telah keluar dari akun.');
    }
}
