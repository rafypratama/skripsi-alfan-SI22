<?php

namespace App\Http\Controllers;

use App\Models\Responden;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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
    public function daftar(Request $request)
    {
        // Validasi semua data pendaftaran mahasiswa
        $request->validate([
            'nama' => 'required|string|max:100',
            'npm' => 'required|string|max:20',
            'program_studi' => 'required|string|max:50',
            'fakultas' => 'required|string|max:50',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'npm.required' => 'NPM wajib diisi.',
            'program_studi.required' => 'Program studi wajib diisi.',
            'fakultas.required' => 'Fakultas wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Gunakan transaksi database agar data users dan responden tersimpan bersamaan
        DB::transaction(function () use ($request) {
            // Simpan akun login ke tabel users dengan role mahasiswa
            $user = User::create([
                'nama' => $request->nama,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'mahasiswa',
            ]);

            // Simpan biodata mahasiswa ke tabel responden (tgl_isi masih null karena belum isi kuesioner)
            Responden::create([
                'id_user' => $user->id_user,
                'nama_responden' => $request->nama,
                'npm' => $request->npm,
                'program_studi' => $request->program_studi,
                'fakultas' => $request->fakultas,
                'tgl_isi' => null,
            ]);
        });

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
