{{-- Halaman daftar akun mahasiswa yang terdaftar di sistem --}}
@extends('layouts.app')

@section('title', 'Data Mahasiswa - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Data Mahasiswa</h4>
        <small class="text-muted">Daftar akun mahasiswa yang dapat login dan mengisi kuesioner</small>
    </div>
    <a href="{{ url('/admin/mahasiswa/create') }}" class="btn btn-primary btn-sm">Daftarkan Mahasiswa</a>
</div>

<div class="app-card p-3">
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>NPM</th>
                    <th>Program Studi</th>
                    <th>Fakultas</th>
                    <th>Status Kuesioner</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswa as $index => $mhs)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mhs->nama }}</td>
                        <td><code>{{ $mhs->username }}</code></td>
                        <td>{{ $mhs->responden?->npm ?? '-' }}</td>
                        <td>{{ $mhs->responden?->program_studi ?? '-' }}</td>
                        <td>{{ $mhs->responden?->fakultas ?? '-' }}</td>
                        <td>
                            @if ($mhs->responden && $mhs->responden->tgl_isi !== null)
                                Sudah Mengisi ({{ $mhs->responden->tgl_isi }})
                            @else
                                Belum Mengisi
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada akun mahasiswa terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
