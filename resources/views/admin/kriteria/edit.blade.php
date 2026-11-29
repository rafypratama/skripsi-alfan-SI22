{{-- Halaman form untuk mengubah data kriteria dan bobotnya --}}
@extends('layouts.app')

@section('title', 'Ubah Kriteria - SPK E-Wallet SAW')

@section('content')
<h4 class="mb-3">Ubah Kriteria</h4>

{{-- Form mengirim perubahan ke KriteriaController@update menggunakan method PUT --}}
<form action="{{ url('/admin/kriteria/' . $kriteria->id_kriteria) }}" method="POST" style="max-width: 500px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="kode_kriteria" class="form-label">Kode Kriteria</label>
        {{-- old() mengisi ulang nilai jika validasi gagal, fallback ke data dari database --}}
        <input type="text" name="kode_kriteria" id="kode_kriteria" class="form-control" value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}" maxlength="5" required>
    </div>

    <div class="mb-3">
        <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
        <input type="text" name="nama_kriteria" id="nama_kriteria" class="form-control" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" maxlength="100" required>
    </div>

    <div class="mb-3">
        <label for="atribut" class="form-label">Atribut</label>
        <select name="atribut" id="atribut" class="form-select" required>
            <option value="benefit" {{ old('atribut', $kriteria->atribut) === 'benefit' ? 'selected' : '' }}>benefit</option>
            <option value="cost" {{ old('atribut', $kriteria->atribut) === 'cost' ? 'selected' : '' }}>cost</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="bobot" class="form-label">Bobot (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="bobot" id="bobot" class="form-control" value="{{ old('bobot', $kriteria->bobot) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('/admin/kriteria') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
