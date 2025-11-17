<!DOCTYPE html>
<html>
<head>
    <title>{{ $title ?? 'Laravel App' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Laravel Multi Role</a>

        @auth
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                {{-- Role-Based Menu --}}
                @if(auth()->user()->role == 'admin')
                    <li class="nav-item"><a class="nav-link" href="/admin">Admin Dashboard</a></li>
                @endif

                @if(auth()->user()->role == 'student')
                    <li class="nav-item"><a class="nav-link" href="/student">Student Dashboard</a></li>
                @endif

                @if(auth()->user()->role == 'staff')
                    <li class="nav-item"><a class="nav-link" href="/staff">Staff Dashboard</a></li>
                @endif

                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout">Logout</a>
                </li>
            </ul>
        </div>
        @endauth
    </div>
</nav>

{{-- MAIN CONTENT --}}
<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
