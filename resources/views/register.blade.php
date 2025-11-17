@extends('layouts.app', ['title' => 'Register'])

@section('content')
<div class="col-md-4 mx-auto">
    <div class="card shadow">

        <div class="card-header text-center bg-success text-white">
            <h4>Register</h4>
        </div>

        <form action="/register" method="POST">
            @csrf

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="name" placeholder="Masukkan Nama Lengkap">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" placeholder="Masukkan Email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan Password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi Password">
                </div>

            </div>

            <div class="card-footer text-center">
                <button class="btn btn-success w-100">Register</button>
                <p class="mt-2">Sudah punya akun? <a href="/">Login</a></p>
            </div>

        </form>

    </div>
</div>
@endsection
