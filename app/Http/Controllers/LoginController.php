<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function index()
    {
        return view('login', [
            'title' => 'Sistem Inventory Proventa Persada Proteksi'
        ]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Coba autentikasi dengan kredensial yang diberikan
        if (Auth::attempt($credentials)) {
            // Update waktu login terakhir
            Auth::user()->update([
                'last_login' => Carbon::now()
            ]);

            // Regenerasi session untuk keamanan
            $request->session()->regenerate();

            // Jika login berhasil, redirect dengan pesan sukses
            return redirect()->intended('/dashboard')
                ->with('success', 'Selamat Datang Kembali, ' . auth()->user()->name . '!');
        }

        // Jika login gagal, kembalikan dengan pesan error
        return redirect()->back()
            ->withInput($request->only('username')) // Mengembalikan input username
            ->with('error', 'Login Gagal');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->intended('/')
                ->with('success', 'Logout Berhasil');

        
    }
}
