@extends('layouts.app')

@section('content')

<style>
.card-merah{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(255,0,0,.25);
}

.card-header{
    background:linear-gradient(90deg,#ff0000,#b30000);
    color:white;
    font-weight:bold;
    font-size:20px;
}

.table thead{
    background:#cc0000;
    color:white;
}

.table tbody tr:hover{
    background:#ffeaea;
    transition:.3s;
}

.btn-merah{
    background:#ff0000;
    color:white;
    border:none;
}

.btn-merah:hover{
    background:#cc0000;
    color:white;
}

.badge-status{
    font-size:14px;
    padding:7px 12px;
}

.status-menunggu{
    background:#ffc107;
    color:black;
}

.status-konfirmasi{
    background:#0d6efd;
    color:white;
}

.status-selesai{
    background:#198754;
    color:white;
}

.status-batal{
    background:#dc3545;
    color:white;
}
</style>

<div class="card card-merah">
    <div class="card-header d-flex justify-content-between align-items-center">
        🔥 Data Reservasi

        @if(auth()->user()->role === 'member')
            <a href="{{ route('reservasis.create') }}" class="btn btn-light">
                + Buat Reservasi
            </a>
        @endif
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>

                    @if(auth()->user()->role === 'admin_lapangan')
                        <th>Member</th>
                    @endif

                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Durasi</th>
                    <th>Total Bayar</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @foreach($reservasis as $reservasi)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    @if(auth()->user()->role === 'admin_lapangan')
                        <td>{{ $reservasi->user->name }}</td>
                    @endif

                    <td>{{ $reservasi->lapangan->nama_lapangan }}</td>

                    <td>{{ $reservasi->tanggal }}</td>

                    <td>{{ $reservasi->jam_mulai }}</td>

                    <td>{{ $reservasi->durasi }} Jam</td>

                    <td>
                        <strong class="text-danger">
                            Rp {{ number_format($reservasi->total_bayar,0,',','.') }}
                        </strong>
                    </td>

                    <td>
                        @if($reservasi->bukti_transfer)
                            <a href="{{ asset('storage/'.$reservasi->bukti_transfer) }}"
                               target="_blank"
                               class="btn btn-success btn-sm">
                                Lihat
                            </a>
                        @else
                            <span class="text-muted">
                                Belum Ada
                            </span>
                        @endif
                    </td>

                    <td>

                        @if($reservasi->status=="Menunggu")
                            <span class="badge badge-status status-menunggu">
                                Menunggu
                            </span>

                        @elseif($reservasi->status=="Dikonfirmasi")
                            <span class="badge badge-status status-konfirmasi">
                                Dikonfirmasi
                            </span>

                        @elseif($reservasi->status=="Selesai")
                            <span class="badge badge-status status-selesai">
                                Selesai
                            </span>

                        @else
                            <span class="badge badge-status status-batal">
                                Dibatalkan
                            </span>
                        @endif

                    </td>

                    <td>

                        @if(auth()->user()->role === 'member' && !$reservasi->bukti_transfer)

                            <a href="{{ route('reservasis.upload.form',$reservasi->id) }}"
                               class="btn btn-primary btn-sm mb-2">
                                Upload Bukti
                            </a>

                        @endif

                        @can('ubah-status-reservasi')

                        <form action="{{ route('reservasis.status',$reservasi->id) }}" method="POST">

                            @csrf

                            <select name="status" class="form-control mb-2">

                                <option value="Dikonfirmasi">
                                    Dikonfirmasi
                                </option>

                                <option value="Selesai">
                                    Selesai
                                </option>

                                <option value="Dibatalkan">
                                    Dibatalkan
                                </option>

                            </select>

                            <button class="btn btn-merah btn-sm w-100">
                                Simpan Status
                            </button>

                        </form>

                        @endcan

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection