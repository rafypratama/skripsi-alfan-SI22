{{-- Halaman kuesioner untuk mahasiswa mengisi penilaian e-wallet --}}
{{-- Mahasiswa hanya bisa mengisi satu kali; jika sudah mengisi akan tampil pesan selesai --}}
@extends('layouts.app')

@section('title', 'Kuesioner - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3">
    <h4 class="mb-0">Kuesioner Penilaian E-Wallet</h4>
    <small class="text-muted">Skala penilaian 1 sampai 5 untuk setiap alternatif e-wallet</small>
</div>

@if ($responden && $responden->tgl_isi !== null)
    {{-- Tampilkan pesan ini jika mahasiswa sudah pernah mengisi kuesioner --}}
    <div class="app-card p-4">
        <div class="alert alert-info mb-3">
            Anda sudah mengisi kuesioner pada {{ $responden->tgl_isi }}. Terima kasih atas partisipasi Anda.
        </div>
        <a href="{{ url('/hasil') }}" class="btn btn-primary btn-sm">Lihat Hasil Perankingan</a>
    </div>
@else
    {{-- Tampilkan biodata responden yang sedang login --}}
    @if ($responden)
        <div class="app-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Data Responden</h6>
            <div class="row small">
                <div class="col-md-3"><strong>Nama:</strong> {{ $responden->nama_responden }}</div>
                <div class="col-md-3"><strong>NPM:</strong> {{ $responden->npm }}</div>
                <div class="col-md-3"><strong>Program Studi:</strong> {{ $responden->program_studi }}</div>
                <div class="col-md-3"><strong>Fakultas:</strong> {{ $responden->fakultas }}</div>
            </div>
        </div>
    @endif

    {{-- Petunjuk pengisian kuesioner --}}
    <div class="app-card p-3 mb-3">
        <p class="fw-bold mb-1">Petunjuk Pengisian:</p>
        <ul class="mb-0 small">
            <li>Berikan nilai <strong>1</strong> sampai <strong>5</strong> untuk setiap e-wallet pada masing-masing kriteria.</li>
            <li>Untuk kriteria <strong>benefit</strong>: 1 = Sangat Buruk, 2 = Buruk, 3 = Cukup, 4 = Baik, 5 = Sangat Baik.</li>
            {{-- Perhatian khusus untuk kriteria cost C4: nilai besar = biaya mahal --}}
            <li>Khusus kriteria <strong>C4 (Biaya Admin - cost)</strong>: nilai yang lebih besar berarti <strong>biaya lebih mahal</strong> (1 = Sangat Murah, 5 = Sangat Mahal).</li>
            <li>Semua isian wajib diisi.</li>
        </ul>
    </div>

    {{-- Form kuesioner dikirim ke KuesionerController@store --}}
    <form action="{{ url('/kuesioner') }}" method="POST">
        @csrf

        {{-- Loop per alternatif e-wallet (A1 sampai A4) --}}
        @foreach ($alternatif as $a)
            <div class="app-card p-3 mb-3">
                <h6 class="fw-bold pb-2 mb-3 border-bottom">{{ $a->kode_alternatif }} - {{ $a->nama_alternatif }}</h6>

                {{-- Loop per kriteria (C1 sampai C5) untuk tiap alternatif --}}
                @foreach ($kriteria as $k)
                    <div class="row align-items-center py-2 border-bottom">
                        <div class="col-md-6 mb-1 mb-md-0">
                            <span class="fw-semibold">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}</span>
                            <span class="badge bg-light text-dark border ms-1">{{ $k->atribut }}</span>
                        </div>
                        <div class="col-md-6">
                            {{-- Pilihan nilai 1 sampai 5 menggunakan radio button --}}
                            <div class="d-flex gap-3">
                                @for ($n = 1; $n <= 5; $n++)
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="nilai[{{ $a->id_alternatif }}][{{ $k->id_kriteria }}]"
                                               id="n_{{ $a->id_alternatif }}_{{ $k->id_kriteria }}_{{ $n }}"
                                               value="{{ $n }}"
                                               {{ old("nilai.{$a->id_alternatif}.{$k->id_kriteria}") == $n ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label" for="n_{{ $a->id_alternatif }}_{{ $k->id_kriteria }}_{{ $n }}">
                                            {{ $n }}
                                        </label>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Kirim Kuesioner</button>
    </form>
@endif
@endsection
