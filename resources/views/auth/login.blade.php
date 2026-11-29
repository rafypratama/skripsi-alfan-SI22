{{-- Halaman form login untuk admin dan mahasiswa --}}
@extends('layouts.app')

@section('title', 'Login - SPK E-Wallet SAW')

@section('content')
<div class="mx-auto mt-3" style="max-width: 420px;">
    <div class="app-card p-4">
        <h4 class="mb-1">Login</h4>
        <p class="text-muted small mb-4">Masuk menggunakan akun admin atau mahasiswa.</p>

        {{-- Form login: mengirim username dan password ke AuthController@login --}}
        <form action="{{ url('/login') }}" method="POST">
            @csrf {{-- Token keamanan untuk mencegah serangan CSRF --}}

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <hr class="my-3">
        {{-- Link ke halaman registrasi untuk mahasiswa yang belum punya akun --}}
        <p class="mb-0 small text-center">
            Mahasiswa belum punya akun? <a href="{{ url('/daftar') }}">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
