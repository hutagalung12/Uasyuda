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
}

.form-control:focus,
.form-select:focus{
    border-color:#ff0000;
    box-shadow:0 0 8px rgba(255,0,0,.4);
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

.alert-total{
    background:#ffe5e5;
    color:#b30000;
    border-left:5px solid red;
}
</style>

<div class="card card-merah">
    <div class="card-header">
        🔥 Buat Reservasi Lapangan
    </div>

    <div class="card-body">

        <form action="{{ route('reservasis.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="fw-bold">Pilih Lapangan</label>
                <select name="lapangan_id" id="lapangan_id" class="form-control" required>
                    <option value="">-- Pilih Lapangan --</option>
                    @foreach($lapangans as $lapangan)
                        <option value="{{ $lapangan->id }}" data-harga="{{ $lapangan->harga_per_jam }}">
                            {{ $lapangan->nama_lapangan }} -
                            Rp {{ number_format($lapangan->harga_per_jam,0,',','.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Durasi (Jam)</label>
                <input type="number" name="durasi" id="durasi" class="form-control" min="1" required>
            </div>

            <div class="alert alert-total">
                <h5>Total Bayar</h5>
                <h3 id="totalText">Rp 0</h3>
                <small>
                    • Sabtu/Minggu tambah 50%<br>
                    • Durasi minimal 3 jam mendapat diskon 10%
                </small>
            </div>

            <button class="btn btn-merah">
                Simpan Reservasi
            </button>

            <a href="{{ route('reservasis.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

<script>
const lapangan = document.getElementById('lapangan_id');
const tanggal = document.getElementById('tanggal');
const durasi = document.getElementById('durasi');
const totalText = document.getElementById('totalText');

function formatRupiah(angka){
    return new Intl.NumberFormat('id-ID',{
        style:'currency',
        currency:'IDR'
    }).format(angka);
}

function hitungTotal(){

    let selected = lapangan.options[lapangan.selectedIndex];
    let harga = parseInt(selected.getAttribute('data-harga')) || 0;
    let jumlahDurasi = parseInt(durasi.value) || 0;
    let total = 0;

    if(tanggal.value){
        let hari = new Date(tanggal.value).getDay();

        if(hari == 0 || hari == 6){
            harga += harga * 0.5;
        }
    }

    total = harga * jumlahDurasi;

    if(jumlahDurasi >= 3){
        total -= total * 0.1;
    }

    totalText.innerHTML = "<strong>"+formatRupiah(total)+"</strong>";
}

lapangan.addEventListener('change', hitungTotal);
tanggal.addEventListener('change', hitungTotal);
durasi.addEventListener('input', hitungTotal);
</script>

@endsection