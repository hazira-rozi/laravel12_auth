@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h3>Dashboard Admin</h3>
    </div>

    <div class="card-body">
        <h5>Selamat datang, <strong>{{ auth()->user()->name }}</strong></h5>
    </div>
</div>
@endsection
