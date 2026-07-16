@extends('layouts.app')

@section('content')
<h3>Tambah Lapangan</h3>

<form action="{{ route('lapangans.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nama Lapangan</label>
        <input type="text" name="nama_lapangan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Harga Per Jam</label>
        <input type="number" name="harga_per_jam" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Foto Lapangan</label>
        <input type="file" name="foto_lapangan" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('lapangans.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection