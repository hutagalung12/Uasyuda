@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Lapangan</h3>
    <a href="{{ route('lapangans.create') }}" class="btn btn-success">Tambah Lapangan</a>
</div>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama Lapangan</th>
        <th>Harga/Jam</th>
        <th>Aksi</th>
    </tr>

    @foreach($lapangans as $lapangan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            @if($lapangan->foto_lapangan)
                <img src="{{ asset('storage/' . $lapangan->foto_lapangan) }}" width="100">
            @else
                Tidak ada foto
            @endif
        </td>
        <td>{{ $lapangan->nama_lapangan }}</td>
        <td>Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}</td>
        <td>
            <a href="{{ route('lapangans.edit', $lapangan->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('lapangans.destroy', $lapangan->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection