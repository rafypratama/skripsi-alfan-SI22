{{-- Halaman beranda admin: menampilkan ringkasan jumlah data dan menu cepat --}}
@extends('layouts.app')

@section('title', 'Beranda Admin - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Beranda Admin</h4>
        <small class="text-muted">Ringkasan data sistem pendukung keputusan metode SAW</small>
    </div>
</div>

{{-- Kartu statistik: menampilkan jumlah alternatif, kriteria, responden, dan total bobot --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="app-card p-3">
            <small class="text-muted text-uppercase fw-semibold d-block">Total Alternatif</small>
            <div class="fs-3 fw-bold my-1">{{ $jumlahAlternatif }}</div>
            <small class="text-muted">E-Wallet</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="app-card p-3">
            <small class="text-muted text-uppercase fw-semibold d-block">Total Kriteria</small>
            <div class="fs-3 fw-bold my-1">{{ $jumlahKriteria }}</div>
            <small class="text-muted">Kriteria Penilaian</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="app-card p-3">
            <small class="text-muted text-uppercase fw-semibold d-block">Responden</small>
            <div class="fs-3 fw-bold my-1">{{ $jumlahResponden }}</div>
            <small class="text-muted">Mahasiswa Terdaftar</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="app-card p-3">
            <small class="text-muted text-uppercase fw-semibold d-block">Total Bobot</small>
            <div class="fs-3 fw-bold my-1">{{ number_format($totalBobot, 0) }}%</div>
            {{-- Tampilkan status apakah total bobot sudah 100% atau belum --}}
            <small class="text-muted">{{ round($totalBobot, 2) == 100 ? 'Sesuai (100%)' : 'Belum 100%' }}</small>
        </div>
    </div>
</div>

{{-- Menu cepat untuk navigasi ke fitur utama admin --}}
<div class="app-card p-3">
    <h6 class="fw-bold mb-3 pb-2 border-bottom">Menu Cepat</h6>
    <div class="row g-2">
        <div class="col-md-3">
            <a href="{{ url('/admin/alternatif') }}" class="btn btn-outline-primary w-100 text-start">Kelola Alternatif</a>
        </div>
        <div class="col-md-3">
            <a href="{{ url('/admin/kriteria') }}" class="btn btn-outline-primary w-100 text-start">Kelola Kriteria &amp; Bobot</a>
        </div>
        <div class="col-md-3">
            <a href="{{ url('/admin/mahasiswa/create') }}" class="btn btn-outline-primary w-100 text-start">Daftarkan Mahasiswa</a>
        </div>
        <div class="col-md-3">
            <a href="{{ url('/hasil') }}" class="btn btn-outline-primary w-100 text-start">Hitung &amp; Hasil SAW</a>
        </div>
    </div>
</div>
@endsection
