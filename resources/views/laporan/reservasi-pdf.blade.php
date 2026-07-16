<!DOCTYPE html>
<html>
<head>
    <title>Laporan Reservasi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Laporan Reservasi Lapangan Futsal</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Member</th>
            <th>Nama Lapangan</th>
            <th>Tanggal & Jam</th>
            <th>Durasi</th>
            <th>Total Bayar</th>
            <th>Status</th>
        </tr>

        @foreach($reservasis as $reservasi)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $reservasi->user->name }}</td>
            <td>{{ $reservasi->lapangan->nama_lapangan }}</td>
            <td>{{ $reservasi->tanggal }} {{ $reservasi->jam_mulai }}</td>
            <td>{{ $reservasi->durasi }} jam</td>
            <td>Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</td>
            <td>{{ $reservasi->status }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>