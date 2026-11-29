{{-- Halaman daftar responden (mahasiswa) dan status pengisian kuesioner mereka --}}
@extends('layouts.app')

@section('title', 'Data Penilaian - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3">
    <h4 class="mb-0">Data Penilaian Responden</h4>
    <small class="text-muted">Daftar mahasiswa dan status pengisian kuesioner</small>
</div>

<div class="app-card p-3">
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Responden</th>
                    <th>NPM</th>
                    <th>Program Studi</th>
                    <th>Fakultas</th>
                    <th>Status Pengisian</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($responden as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $r->nama_responden }}</td>
                        <td>{{ $r->npm }}</td>
                        <td>{{ $r->program_studi }}</td>
                        <td>{{ $r->fakultas }}</td>
                        <td>
                            {{-- Tampilkan tanggal isi jika sudah mengisi, atau "Belum Mengisi" --}}
                            @if ($r->tgl_isi !== null)
                                Sudah Mengisi ({{ $r->tgl_isi }})
                            @else
                                Belum Mengisi
                            @endif
                        </td>
                        <td>
                            {{-- Tombol Lihat/Ubah selalu muncul --}}
                            <a href="{{ url('/admin/penilaian/' . $r->id_responden) }}" class="btn btn-primary btn-sm">Lihat / Ubah</a>

                            {{-- Tombol Hapus hanya muncul jika responden sudah mengisi kuesioner --}}
                            @if ($r->tgl_isi !== null)
                                <form action="{{ url('/admin/penilaian/' . $r->id_responden) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus semua penilaian responden ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data responden.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
