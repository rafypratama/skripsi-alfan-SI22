{{-- Layout utama aplikasi SPK E-Wallet SAW --}}
{{-- Semua halaman menggunakan layout ini dengan @extends('layouts.app') --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK E-Wallet SAW')</title>
    {{-- Bootstrap 5 disimpan lokal di folder public/css (bukan CDN) --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <style>
        body {
            background-color: #f5f7fa;
            color: #212529;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }
        .app-header {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
        .app-sidebar {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }
        .app-sidebar .nav-link {
            color: #343a40;
            border-radius: 5px;
            padding: 0.5rem 0.75rem;
            font-size: 0.92rem;
        }
        .app-sidebar .nav-link:hover {
            background-color: #f1f3f5;
        }
        /* Menu aktif di sidebar ditandai warna biru */
        .app-sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff;
            font-weight: 600;
        }
        .app-card {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }
        /* Header tabel diberi warna abu-abu muda */
        table.table thead th {
            background-color: #f2f2f2;
        }
        /* Sembunyikan elemen .no-print saat mencetak laporan */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
            }
            .app-card {
                border: 1px solid #000000 !important;
            }
        }
    </style>
</head>
<body class="min-vh-100 d-flex flex-column">

    {{-- Header atas: nama aplikasi, info user, dan tombol logout --}}
    <header class="app-header py-3 mb-4 no-print">
        <div class="container-fluid px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <a href="{{ url('/') }}" class="text-decoration-none text-dark">
                    <h5 class="mb-0 fw-bold">SPK Pemilihan E-Wallet Terbaik (SAW)</h5>
                </a>
                <small class="text-muted">Universitas Bahaudin Mudhary Madura</small>
            </div>

            @auth
                {{-- Tampilkan nama user, badge role, dan tombol logout jika sudah login --}}
                <div class="d-flex align-items-center gap-2">
                    <div class="border rounded px-2 py-1 bg-light small">
                        <span class="fw-semibold">{{ auth()->user()->nama }}</span>
                        <span class="badge bg-secondary ms-1 text-uppercase">{{ auth()->user()->role }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <div class="container-fluid px-4 flex-grow-1 pb-5">
        @auth
            {{-- Tata letak dua kolom: sidebar kiri dan konten kanan --}}
            <div class="row g-4">

                {{-- Sidebar navigasi (disembunyikan saat cetak) --}}
                <aside class="col-md-3 col-lg-2 no-print">
                    <div class="app-sidebar p-3">
                        <div class="pb-2 mb-2 border-bottom">
                            <span class="fw-semibold small">
                                {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Panel Mahasiswa' }}
                            </span>
                        </div>

                        {{-- Tampilkan menu yang berbeda berdasarkan role user --}}
                        <nav class="nav flex-column gap-1">
                            @if (auth()->user()->role === 'admin')
                                {{-- Menu khusus admin --}}
                                <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">
                                    Beranda
                                </a>
                                <a class="nav-link {{ request()->is('admin/alternatif*') ? 'active' : '' }}" href="{{ url('/admin/alternatif') }}">
                                    Data Alternatif
                                </a>
                                <a class="nav-link {{ request()->is('admin/kriteria*') ? 'active' : '' }}" href="{{ url('/admin/kriteria') }}">
                                    Kriteria &amp; Bobot
                                </a>
                                <a class="nav-link {{ request()->is('admin/mahasiswa*') ? 'active' : '' }}" href="{{ url('/admin/mahasiswa') }}">
                                    Data Mahasiswa
                                </a>
                                <a class="nav-link {{ request()->is('admin/penilaian*') ? 'active' : '' }}" href="{{ url('/admin/penilaian') }}">
                                    Data Penilaian
                                </a>
                                <a class="nav-link {{ request()->is('hasil*') ? 'active' : '' }}" href="{{ url('/hasil') }}">
                                    Hitung &amp; Hasil SAW
                                </a>
                            @else
                                {{-- Menu khusus mahasiswa --}}
                                <a class="nav-link {{ request()->is('kuesioner*') ? 'active' : '' }}" href="{{ url('/kuesioner') }}">
                                    Isi Kuesioner
                                </a>
                                <a class="nav-link {{ request()->is('hasil*') ? 'active' : '' }}" href="{{ url('/hasil') }}">
                                    Hasil Perankingan
                                </a>
                            @endif
                        </nav>
                    </div>
                </aside>

                {{-- Konten utama halaman --}}
                <main class="col-md-9 col-lg-10">
                    {{-- Tampilkan pesan sukses jika ada --}}
                    @if (session('success'))
                        <div class="alert alert-success no-print">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Tampilkan pesan error jika ada --}}
                    @if (session('error'))
                        <div class="alert alert-danger no-print">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Tampilkan daftar error validasi form jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger no-print">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Konten spesifik tiap halaman diisi di sini --}}
                    @yield('content')
                </main>
            </div>
        @else
            {{-- Halaman untuk tamu (belum login): login dan registrasi --}}
            @if (session('success'))
                <div class="alert alert-success mx-auto" style="max-width: 520px;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mx-auto" style="max-width: 520px;">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mx-auto" style="max-width: 520px;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        @endauth
    </div>
</body>
</html>
