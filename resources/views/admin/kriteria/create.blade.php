{{-- Halaman form untuk menambah kriteria penilaian baru --}}
@extends('layouts.app')

@section('title', 'Tambah Kriteria - SPK E-Wallet SAW')

@section('content')
<h4 class="mb-3">Tambah Kriteria</h4>

{{-- Form mengirim data ke KriteriaController@store --}}
<form action="{{ url('/admin/kriteria') }}" method="POST" style="max-width: 500px;">
    @csrf

    <div class="mb-3">
        <label for="kode_kriteria" class="form-label">Kode Kriteria</label>
        {{-- Kode singkat, contoh: C1, C2, C3, C4, C5 --}}
        <input type="text" name="kode_kriteria" id="kode_kriteria" class="form-control" value="{{ old('kode_kriteria') }}" maxlength="5" required>
    </div>

    <div class="mb-3">
        <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
        <input type="text" name="nama_kriteria" id="nama_kriteria" class="form-control" value="{{ old('nama_kriteria') }}" maxlength="100" required>
    </div>

    <div class="mb-3">
        <label for="atribut" class="form-label">Atribut</label>
        {{-- benefit = nilai besar lebih baik; cost = nilai kecil lebih baik --}}
        <select name="atribut" id="atribut" class="form-select" required>
            <option value="benefit" {{ old('atribut') === 'benefit' ? 'selected' : '' }}>benefit</option>
            <option value="cost" {{ old('atribut') === 'cost' ? 'selected' : '' }}>cost</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="bobot" class="form-label">Bobot (%)</label>
        {{-- Bobot dalam persen, total semua kriteria harus 100 --}}
        <input type="number" step="0.01" min="0" max="100" name="bobot" id="bobot" class="form-control" value="{{ old('bobot') }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('/admin/kriteria') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
