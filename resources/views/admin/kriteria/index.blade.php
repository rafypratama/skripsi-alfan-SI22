{{-- Halaman daftar kriteria penilaian beserta total bobotnya --}}
@extends('layouts.app')

@section('title', 'Data Kriteria - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Data Kriteria &amp; Bobot</h4>
        <small class="text-muted">Atribut benefit/cost dan bobot masing-masing kriteria</small>
    </div>
    <a href="{{ url('/admin/kriteria/create') }}" class="btn btn-primary btn-sm">Tambah Kriteria</a>
</div>

<div class="app-card p-3 mb-3">
    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="width: 100px;">Kode</th>
                    <th>Nama Kriteria</th>
                    <th style="width: 120px;">Atribut</th>
                    <th style="width: 120px;">Bobot (%)</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kriteria as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->kode_kriteria }}</td>
                        <td>{{ $item->nama_kriteria }}</td>
                        <td>{{ $item->atribut }}</td>
                        <td>{{ number_format($item->bobot, 2) }}</td>
                        <td>
                            <a href="{{ url('/admin/kriteria/' . $item->id_kriteria . '/edit') }}" class="btn btn-primary btn-sm">Ubah</a>
                            <form action="{{ url('/admin/kriteria/' . $item->id_kriteria) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data kriteria.</td>
                    </tr>
                @endforelse
            </tbody>
            {{-- Footer tabel: menampilkan total keseluruhan bobot semua kriteria --}}
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total Bobot</th>
                    <th colspan="2">{{ number_format($totalBobot, 2) }}%</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- Peringatan jika total bobot belum 100% (perhitungan SAW tidak bisa dijalankan) --}}
@if (round($totalBobot, 2) != 100)
    <div class="alert alert-warning">
        Total bobot saat ini {{ number_format($totalBobot, 2) }}%. Total bobot harus 100% agar perhitungan SAW dapat dijalankan.
    </div>
@endif
@endsection
