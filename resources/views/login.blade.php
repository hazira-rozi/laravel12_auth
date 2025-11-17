@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="col-md-4 mx-auto">
    <div class="card shadow">

        <div class="card-header text-center bg-primary text-white">
            <h4>Login</h4>
        </div>

        <form action="login" method="POST">
            @csrf

            <div class="card-body">

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" placeholder="Masukkan Email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password">
                </div>

            </div>

            <div class="card-footer text-center">
                <button class="btn btn-primary w-100">Login</button>
                <p class="mt-2">Belum punya akun? <a href="register">Daftar</a></p>
            </div>
        </form>

    </div>
</div>
@endsection
