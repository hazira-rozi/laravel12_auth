@extends('layouts.app', ['title' => 'Dashboard Staff'])

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h3>Dashboard Staff</h3>
    </div>

    <div class="card-body">
        <h5>Selamat datang, <strong>{{ auth()->user()->name }}</strong></h5>
    </div>
</div>
@endsection
