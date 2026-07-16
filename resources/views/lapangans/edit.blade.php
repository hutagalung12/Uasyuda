@extends('layouts.app')

@section('content')
<h3>Edit Lapangan</h3>

<form action="{{ route('lapangans.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama Lapangan</label>
        <input type="text" name="nama_lapangan" class="form-control" value="{{ $lapangan->nama_lapangan }}" required>
    </div>

    <div class="mb-3">
        <label>Harga Per Jam</label>
        <input type="number" name="harga_per_jam" class="form-control" value="{{ $lapangan->harga_per_jam }}" required>
    </div>

    <div class="mb-3">
        <label>Foto Lapangan</label>
        <input type="file" name="foto_lapangan" class="form-control">

        @if($lapangan->foto_lapangan)
            <br>
            <img src="{{ asset('storage/' . $lapangan->foto_lapangan) }}" width="120">
        @endif
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('lapangans.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection