{{-- Halaman registrasi mahasiswa baru --}}
{{-- Setelah daftar, sistem menyimpan data ke tabel users dan tabel responden secara bersamaan --}}
@extends('layouts.app')

@section('title', 'Daftar Mahasiswa - SPK E-Wallet SAW')

@section('content')
<div class="mx-auto mt-2" style="max-width: 520px;">
    <div class="app-card p-4">
        <h4 class="mb-1">Registrasi Mahasiswa</h4>
        <p class="text-muted small mb-4">Lengkapi data diri untuk mengisi kuesioner.</p>

        {{-- Form pendaftaran: mengirim data ke AuthController@daftar --}}
        <form action="{{ url('/daftar') }}" method="POST">
            @csrf

            {{-- Data identitas mahasiswa yang akan disimpan ke tabel responden --}}
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>

            <div class="mb-3">
                <label for="npm" class="form-label">NPM</label>
                <input type="text" name="npm" id="npm" class="form-control" value="{{ old('npm') }}" required>
            </div>

            <div class="mb-3">
                <label for="program_studi" class="form-label">Program Studi</label>
                <input type="text" name="program_studi" id="program_studi" class="form-control" value="{{ old('program_studi') }}" required>
            </div>

            <div class="mb-3">
                <label for="fakultas" class="form-label">Fakultas</label>
                <input type="text" name="fakultas" id="fakultas" class="form-control" value="{{ old('fakultas') }}" required>
            </div>

            {{-- Data akun login yang akan disimpan ke tabel users --}}
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            {{-- Konfirmasi password harus sama dengan password di atas --}}
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>

        <hr class="my-3">
        <p class="mb-0 small text-center">
            Sudah punya akun? <a href="{{ url('/login') }}">Login di sini</a>
        </p>
    </div>
</div>
@endsection
