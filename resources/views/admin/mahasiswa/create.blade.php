{{-- Halaman form pendaftaran akun mahasiswa baru oleh admin --}}
@extends('layouts.app')

@section('title', 'Daftarkan Mahasiswa - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3">
    <h4 class="mb-0">Daftarkan Akun Mahasiswa</h4>
    <small class="text-muted">Buat akun login baru sekaligus data responden untuk mahasiswa</small>
</div>

<div class="app-card p-4" style="max-width: 560px;">
    <form action="{{ url('/admin/mahasiswa') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" maxlength="100" required>
        </div>

        <div class="mb-3">
            <label for="npm" class="form-label">NPM</label>
            <input type="text" name="npm" id="npm" class="form-control" value="{{ old('npm') }}" maxlength="20" required>
        </div>

        <div class="mb-3">
            <label for="program_studi" class="form-label">Program Studi</label>
            <input type="text" name="program_studi" id="program_studi" class="form-control" value="{{ old('program_studi') }}" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="fakultas" class="form-label">Fakultas</label>
            <input type="text" name="fakultas" id="fakultas" class="form-control" value="{{ old('fakultas') }}" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" maxlength="50" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Akun</button>
        <a href="{{ url('/admin/mahasiswa') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
