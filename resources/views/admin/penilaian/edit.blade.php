{{-- Halaman form untuk admin melihat dan mengubah nilai kuesioner satu responden --}}
@extends('layouts.app')

@section('title', 'Detail Penilaian - SPK E-Wallet SAW')

@section('content')
<h4 class="mb-3">Penilaian Responden: {{ $responden->nama_responden }}</h4>
<p class="mb-3">
    NPM: {{ $responden->npm }} | Program Studi: {{ $responden->program_studi }} | Fakultas: {{ $responden->fakultas }}
</p>

{{-- Tampilkan peringatan jika responden belum pernah mengisi --}}
@if ($responden->tgl_isi === null && empty($nilaiMap))
    <div class="alert alert-warning">
        Responden ini belum mengisi kuesioner.
    </div>
@endif

{{-- Form untuk mengubah nilai kuesioner responden, dikirim ke PenilaianController@update --}}
<form action="{{ url('/admin/penilaian/' . $responden->id_responden) }}" method="POST">
    @csrf
    @method('PUT')

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Alternatif</th>
                @foreach ($kriteria as $k)
                    {{-- Kolom per kriteria, tampilkan kode, nama, dan atributnya --}}
                    <th>{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }} ({{ $k->atribut }})</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatif as $a)
                <tr>
                    <td><strong>{{ $a->kode_alternatif }}</strong> - {{ $a->nama_alternatif }}</td>
                    @foreach ($kriteria as $k)
                        @php
                            {{-- Ambil nilai yang sudah ada dari nilaiMap, atau pakai old() jika form dikembalikan karena error --}}
                            $val = old("nilai.{$a->id_alternatif}.{$k->id_kriteria}", $nilaiMap[$a->id_alternatif][$k->id_kriteria] ?? '');
                        @endphp
                        <td>
                            <select name="nilai[{{ $a->id_alternatif }}][{{ $k->id_kriteria }}]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih --</option>
                                @for ($n = 1; $n <= 5; $n++)
                                    <option value="{{ $n }}" {{ $val == $n ? 'selected' : '' }}>{{ $n }}</option>
                                @endfor
                            </select>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ url('/admin/penilaian') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
