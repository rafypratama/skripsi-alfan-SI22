<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMahasiswaRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function formLogin()
    {
        return view('auth.login');
    }

    // Memproses login user (admin atau mahasiswa) berdasarkan username dan password
    public function login(Request $request)
    {
        // Validasi input agar username dan password tidak kosong
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Cek kecocokan username dan password di tabel users
        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            // Buat ulang session ID untuk keamanan setelah login
            $request->session()->regenerate();

            // Arahkan halaman sesuai role user yang login
            if (Auth::user()->role === 'admin') {
                return redirect('/admin');
            }

            return redirect('/kuesioner');
        }

        // Jika gagal login, kembalikan ke halaman login dengan pesan error
        return back()->withInput($request->only('username'))->with('error', 'Username atau password salah.');
    }

    // Menampilkan halaman form pendaftaran (registrasi) mahasiswa
    public function formDaftar()
    {
        return view('auth.daftar');
    }

    // Memproses pendaftaran mahasiswa baru (menyimpan ke tabel users dan responden)
    public function daftar(StoreMahasiswaRequest $request)
    {
        User::buatAkunMahasiswa($request->validated());

        // Setelah berhasil daftar, arahkan ke halaman login
        return redirect('/login')->with('success', 'Pendaftaran berhasil. Silakan login.');
    }

    // Memproses logout dan menghapus sesi login user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}
