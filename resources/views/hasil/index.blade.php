{{-- Halaman hasil perhitungan SAW: menampilkan matriks X, matriks R, nilai preferensi, peringkat, dan kesimpulan --}}
{{-- Halaman ini bisa dilihat oleh admin maupun mahasiswa yang sudah login --}}
@extends('layouts.app')

@section('title', 'Hasil Perankingan SAW - SPK E-Wallet SAW')

@section('content')
<div class="app-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h4 class="mb-0">Hasil Perhitungan Metode SAW</h4>
        <small class="text-muted">Matriks Keputusan (X), Normalisasi (R), dan Nilai Preferensi (V)</small>
    </div>
    {{-- Tombol Hitung dan Cetak disembunyikan saat mencetak --}}
    <div class="no-print d-flex gap-2">
        @if (auth()->user()->role === 'admin')
            {{-- Tombol Hitung SAW: hanya admin yang bisa menjalankan perhitungan --}}
            <form action="{{ url('/admin/hitung') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Hitung SAW</button>
            </form>
        @endif
        @if ($hasil->isNotEmpty())
            {{-- Tombol Cetak: memanggil window.print() bawaan browser --}}
            <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">Cetak</button>
        @endif
    </div>
</div>

@if ($hasil->isEmpty())
    {{-- Belum ada hasil: tampilkan info dan panduan ke admin --}}
    <div class="app-card p-4">
        <div class="alert alert-info mb-0">
            Belum ada hasil perhitungan SAW.
            @if (auth()->user()->role === 'admin')
                Silakan klik tombol <strong>Hitung SAW</strong> untuk menjalankan perhitungan.
            @endif
        </div>
    </div>
@else
    @php
        // Ambil alternatif dengan peringkat 1 (nilai preferensi terbesar)
        $terbaik = $hasil->first();
    @endphp

    {{-- Kotak kesimpulan: tampilkan e-wallet terbaik di bagian paling atas --}}
    <div class="app-card p-3 mb-3 border-primary">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <small class="text-muted text-uppercase fw-semibold d-block">Rekomendasi E-Wallet Terbaik (Peringkat #1)</small>
                <div class="fs-5 fw-bold">
                    {{ $terbaik->alternatif->kode_alternatif }} {{ $terbaik->alternatif->nama_alternatif }}
                    <span class="text-muted fs-6 fw-normal">(Nilai Preferensi: {{ number_format($terbaik->nilai_preferensi, 4) }})</span>
                </div>
            </div>
            <small class="text-muted">Tanggal hitung: {{ $terbaik->tgl_hitung }}</small>
        </div>
    </div>

    {{-- Tampilkan matriks X dan R hanya jika data penilaian tersedia --}}
    @if (!empty($matriksX))
        {{-- Langkah 1: Matriks Keputusan X (rata-rata nilai semua responden) --}}
        <div class="app-card p-3 mb-3">
            <h6 class="fw-bold mb-3">1. Matriks Keputusan (X)</h6>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach ($kriteria as $k)
                                <th>{{ $k->kode_kriteria }} ({{ $k->atribut }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatif as $a)
                            <tr>
                                <td>{{ $a->kode_alternatif }} - {{ $a->nama_alternatif }}</td>
                                @foreach ($kriteria as $k)
                                    {{-- Tampilkan nilai rata-rata 4 angka desimal --}}
                                    <td>{{ number_format($matriksX[$a->id_alternatif][$k->id_kriteria] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Langkah 2: Matriks Normalisasi R (benefit: xij/max, cost: min/xij) --}}
        <div class="app-card p-3 mb-3">
            <h6 class="fw-bold mb-3">2. Matriks Normalisasi (R)</h6>
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach ($kriteria as $k)
                                {{-- Tampilkan bobot tiap kriteria di header --}}
                                <th>{{ $k->kode_kriteria }} (Bobot {{ number_format($k->bobot, 2) }}%)</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatif as $a)
                            <tr>
                                <td>{{ $a->kode_alternatif }} - {{ $a->nama_alternatif }}</td>
                                @foreach ($kriteria as $k)
                                    <td>{{ number_format($matriksR[$a->id_alternatif][$k->id_kriteria] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Langkah 3: Tabel nilai preferensi akhir dan peringkat --}}
    <div class="app-card p-3">
        <h6 class="fw-bold mb-3">3. Nilai Preferensi (V) dan Peringkat</h6>
        <div class="table-responsive">
            <table class="table table-bordered mb-3">
                <thead>
                    <tr>
                        <th style="width: 100px;">Peringkat</th>
                        <th style="width: 120px;">Kode</th>
                        <th>Nama Alternatif</th>
                        <th style="width: 180px;">Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil as $item)
                        <tr>
                            <td>{{ $item->peringkat }}</td>
                            <td>{{ $item->alternatif->kode_alternatif }}</td>
                            <td>{{ $item->alternatif->nama_alternatif }}</td>
                            <td>{{ number_format($item->nilai_preferensi, 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Kalimat kesimpulan akhir yang akan muncul di laporan cetak --}}
        <p class="mb-0">
            <strong>Kesimpulan:</strong> E-wallet terbaik adalah <strong>{{ $terbaik->alternatif->kode_alternatif }} {{ $terbaik->alternatif->nama_alternatif }}</strong> dengan nilai preferensi <strong>{{ number_format($terbaik->nilai_preferensi, 4) }}</strong>.
        </p>
    </div>
@endif
@endsection
