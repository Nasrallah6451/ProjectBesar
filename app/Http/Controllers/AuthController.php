<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login'); // Mengarah ke resources/views/auth/login.blade.php
    }

    /**
     * Memproses masuk akun (Login).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard'); // Jika sukses, masuk ke dashboard
        }

        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Mengeluarkan user (Logout) dan kembali ke landing page.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Membersihkan session dan token csrf agar aman dari pembajakan session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Berhasil logout langsung kembali ke halaman landing awal
        return redirect()->route('landing');
    }
}