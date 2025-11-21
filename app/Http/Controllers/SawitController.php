<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller; // Pastikan ini di-import

class SawitController extends Controller // Controller harus meng-extend Base Controller
{
    /**
     * 1. Menampilkan form login (GET /).
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showLoginForm()
    {
        // Jika user sudah login, langsung arahkan ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Tampilkan view login, yang berada di 'resources/views/auth/login.blade.php'
        return view('auth.login');
    }

    /**
     * 2. Memproses permintaan login (POST /login).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validasi input: pastikan kedua field terisi
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Coba proses autentikasi.
        // Catatan: Pastikan kolom identifikasi di database Anda adalah 'username'.
        if (Auth::attempt($credentials)) {
            // Jika autentikasi berhasil
            
            // Meregenerasi session untuk keamanan (mencegah Session Fixation)
            $request->session()->regenerate();
            
            // Arahkan ke halaman dashboard (menggunakan nama route: 'dashboard')
            return redirect()->route('dashboard');

        } else {
            // Jika autentikasi gagal
            
            // Mengarahkan kembali ke form login dengan input yang tidak berhasil (kecuali password)
            // dan pesan error yang akan ditampilkan di view.
            return back()->withInput($request->only('username'))->with('error', 'Username atau Password salah. Silakan coba lagi.');
        }
    }

    /**
     * 3. Menampilkan halaman dashboard (GET /dashboard).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Menampilkan view dashboard, yang berada di 'resources/views/admin/dashboard.blade.php'
        // Route ini harus dilindungi oleh middleware 'auth'.
        return view('admin.dashboard');
    }

    /**
     * 4. Memproses logout (GET /logout).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // 1. Log out pengguna
        Auth::logout();

        // 2. Menginvalidasi session saat ini
        $request->session()->invalidate();

        // 3. Meregenerasi token CSRF untuk keamanan
        $request->session()->regenerateToken();

        // 4. Redirect kembali ke halaman login (menggunakan nama route: 'login')
        return redirect()->route('login')->with('success', 'Anda berhasil keluar dari sistem.');
    }
}