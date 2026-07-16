@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                Login Sistem Reservasi Futsal
            </div>

            <div class="card-body">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-success w-100">Login</button>
                </form>

                <hr>

                <p class="mb-1"><b>Admin:</b> admin@lapangan.com / 12345678</p>
                <p><b>Member:</b> member@lapangan.com / 12345678</p>
            </div>
        </div>
    </div>
</div>
@endsection