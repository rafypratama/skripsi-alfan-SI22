@extends('layouts.app')

@section('title', 'Ubah Alternatif - SPK E-Wallet SAW')

@section('content')
<h4 class="mb-3">Ubah Alternatif</h4>

<form action="{{ url('/admin/alternatif/' . $alternatif->id_alternatif) }}" method="POST" style="max-width: 500px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="kode_alternatif" class="form-label">Kode Alternatif</label>
        <input type="text" name="kode_alternatif" id="kode_alternatif" class="form-control" value="{{ old('kode_alternatif', $alternatif->kode_alternatif) }}" maxlength="5" required>
    </div>

    <div class="mb-3">
        <label for="nama_alternatif" class="form-label">Nama Alternatif</label>
        <input type="text" name="nama_alternatif" id="nama_alternatif" class="form-control" value="{{ old('nama_alternatif', $alternatif->nama_alternatif) }}" maxlength="50" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('/admin/alternatif') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
