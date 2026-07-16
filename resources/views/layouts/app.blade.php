<!DOCTYPE html>
<html>
<head>
    <title>Sistem Reservasi Lapangan Futsal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color:#fff5f5;">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('reservasis.index') }}">
            🔥 Reservasi Futsal
        </a>

        @auth
            <div class="d-flex gap-2">
                <a href="{{ route('reservasis.index') }}" class="btn btn-outline-light btn-sm">
                    Reservasi
                </a>

                @if(auth()->user()->role === 'admin_lapangan')
                    <a href="{{ route('lapangans.index') }}" class="btn btn-outline-light btn-sm">
                        Data Lapangan
                    </a>

                    <a href="{{ route('laporan.reservasi.pdf') }}" class="btn btn-warning btn-sm">
                        Cetak PDF
                    </a>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-dark btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-danger">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>