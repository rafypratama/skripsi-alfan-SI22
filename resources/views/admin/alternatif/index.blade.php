{{-- Halaman daftar alternatif e-wallet yang tersimpan di database --}}
@extends('layouts.app')

@section('title', 'Data Alternatif - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Data Alternatif</h4>
        <small class="text-muted">Daftar e-wallet yang dievaluasi</small>
    </div>
    {{-- Tombol menuju form tambah alternatif baru --}}
    <a href="{{ url('/admin/alternatif/create') }}" class="btn btn-primary btn-sm">Tambah Alternatif</a>
</div>

<div class="app-card p-3">
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="width: 120px;">Kode</th>
                    <th>Nama Alternatif</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($alternatif as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_alternatif }}</td>
                        <td>{{ $item->nama_alternatif }}</td>
                        <td>
                            {{-- Tombol ubah: menuju form edit alternatif --}}
                            <a href="{{ url('/admin/alternatif/' . $item->id_alternatif . '/edit') }}" class="btn btn-primary btn-sm">Ubah</a>

                            {{-- Tombol hapus: mengirim request DELETE ke AlternatifController@destroy --}}
                            <form action="{{ url('/admin/alternatif/' . $item->id_alternatif) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alternatif ini?')">
                                @csrf
                                @method('DELETE') {{-- Method spoofing karena HTML form hanya mendukung GET dan POST --}}
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data alternatif.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
