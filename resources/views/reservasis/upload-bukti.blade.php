@extends('layouts.app')

@section('content')

<style>
.card-merah{
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(255,0,0,.25);
}

.card-header{
    background: linear-gradient(90deg,#ff0000,#b30000);
    color: white;
    font-weight: bold;
    font-size: 20px;
}

.info-box{
    background: #fff5f5;
    border-left: 5px solid #ff0000;
    border-radius: 10px;
}

.form-control:focus{
    border-color: #ff0000;
    box-shadow: 0 0 8px rgba(255,0,0,.4);
}

.btn-merah{
    background: #ff0000;
    color: white;
    border: none;
}

.btn-merah:hover{
    background: #cc0000;
    color: white;
}
</style>

<div class="card card-merah">

    <div class="card-header">
        🔥 Upload Bukti Transfer
    </div>

    <div class="card-body">

        <div class="card info-box mb-4">
            <div class="card-body">

                <h5 class="text-danger mb-3">Detail Reservasi</h5>

                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="180">Lapangan</th>
                        <td>: {{ $reservasi->lapangan->nama_lapangan }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal</th>
                        <td>: {{ $reservasi->tanggal }}</td>
                    </tr>

                    <tr>
                        <th>Total Bayar</th>
                        <td>
                            : <strong class="text-danger">
                                Rp {{ number_format($reservasi->total_bayar,0,',','.') }}
                              </strong>
                        </td>
                    </tr>
                </table>

            </div>
        </div>

        <form action="{{ route('reservasis.upload', $reservasi->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="fw-bold">
                    Pilih Bukti Transfer
                </label>

                <input type="file"
                       name="bukti_transfer"
                       class="form-control"
                       accept=".jpg,.jpeg,.png"
                       required>

                <small class="text-muted">
                    Format yang diperbolehkan:
                    JPG, JPEG, PNG (maksimal 2 MB).
                </small>

            </div>

            <button class="btn btn-merah">
                📤 Upload Bukti
            </button>

            <a href="{{ route('reservasis.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection