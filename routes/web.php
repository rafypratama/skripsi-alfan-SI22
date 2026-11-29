<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\KuesionerController;
use App\Http\Controllers\PenilaianController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect('/admin')
            : redirect('/kuesioner');
    }

    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);
    Route::resource('/admin/alternatif', AlternatifController::class)
        ->parameters(['alternatif' => 'alternatif'])
        ->except(['show']);
    Route::resource('/admin/kriteria', KriteriaController::class)
        ->parameters(['kriteria' => 'kriteria'])
        ->except(['show']);

    Route::get('/admin/penilaian', [PenilaianController::class, 'index']);
    Route::get('/admin/penilaian/{id_responden}', [PenilaianController::class, 'show']);
    Route::put('/admin/penilaian/{id_responden}', [PenilaianController::class, 'update']);
    Route::delete('/admin/penilaian/{id_responden}', [PenilaianController::class, 'destroy']);

    Route::post('/admin/hitung', [HasilController::class, 'hitung']);
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/kuesioner', [KuesionerController::class, 'index']);
    Route::post('/kuesioner', [KuesionerController::class, 'store']);
});

Route::get('/hasil', [HasilController::class, 'index'])->middleware('auth');
