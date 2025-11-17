@extends('layouts.app', ['title' => 'Dashboard Student'])

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h3>Dashboard Student</h3>
    </div>

    <div class="card-body">
        <h5>Selamat datang, <strong>{{ auth()->user()->name }}</strong></h5>
    </div>
</div>
@endsection
