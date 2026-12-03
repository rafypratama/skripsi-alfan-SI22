<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PenilaianController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman utama: jika sudah login arahkan sesuai role, jika belum arahkan ke /login
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect('/admin')
            : redirect('/kuesioner');
    }

    return redirect('/login');
});

// Route untuk tamu (belum login): halaman login dan registrasi mahasiswa
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

// Route logout (hanya bisa diakses jika sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Group route khusus Admin (wajib login dan role = admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Beranda admin
    Route::get('/admin', [AdminController::class, 'index']);

    // CRUD data alternatif e-wallet
    Route::resource('/admin/alternatif', AlternatifController::class)
        ->parameters(['alternatif' => 'alternatif'])
        ->except(['show']);

    // CRUD data kriteria & bobot
    Route::resource('/admin/kriteria', KriteriaController::class)
        ->parameters(['kriteria' => 'kriteria'])
        ->except(['show']);

    // Daftar & pendaftaran akun mahasiswa baru oleh admin
    Route::get('/admin/mahasiswa', [MahasiswaController::class, 'index']);
    Route::get('/admin/mahasiswa/create', [MahasiswaController::class, 'create']);
    Route::post('/admin/mahasiswa', [MahasiswaController::class, 'store']);

    // Kelola data penilaian responden (daftar, lihat/ubah, hapus)
    Route::get('/admin/penilaian', [PenilaianController::class, 'index']);
    Route::get('/admin/penilaian/{id_responden}', [PenilaianController::class, 'show']);
    Route::put('/admin/penilaian/{id_responden}', [PenilaianController::class, 'update']);
    Route::delete('/admin/penilaian/{id_responden}', [PenilaianController::class, 'destroy']);

    // Jalankan proses perhitungan SAW
    Route::post('/admin/hitung', [HasilController::class, 'hitung']);
});

// Group route khusus Mahasiswa (wajib login dan role = mahasiswa)
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/kuesioner', [KuesionerController::class, 'index']);
    Route::post('/kuesioner', [KuesionerController::class, 'store']);
});

// Halaman hasil perankingan SAW (bisa dilihat oleh admin maupun mahasiswa yang sudah login)
Route::get('/hasil', [HasilController::class, 'index'])->middleware('auth');
