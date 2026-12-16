<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Sekur Parking</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            position: fixed; top: 56px; left: 0; bottom: 0;
            width: 220px; background-color: #212529; overflow-y: auto;
        }
        .sidebar a { display: block; color: #fff; padding: 12px 20px; text-decoration: none; }
        .sidebar a:hover, .sidebar a.active { background-color: #0d6efd; }
        .content { margin-left: 220px; padding: 80px 24px 24px; min-height: 100vh; }
        .card { border-radius: 10px; border: 0; }
        @media (max-width: 767px) {
            .sidebar { position: static; width: 100%; margin-top: 56px; }
            .content { margin-left: 0; padding-top: 16px; min-height: auto; }
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-dark fixed-top shadow-sm px-3" style="height:56px; background:#2b2d31; border-bottom:3px solid #4dabf7">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">Sekur <span style="color:#4dabf7">Parking</span> <small class="fw-normal text-white-50">Admin</small></a>
        <div class="dropdown">
            <a class="text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-item-text text-muted"><small>&#64;{{ Auth::user()->username }}</small></li>
                <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank">Lihat Website</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Sidebar --}}
    <div class="sidebar shadow-sm">
        <h6 class="text-center text-white-50 text-uppercase py-3 mb-0">Menu Admin</h6>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.parkir.index') }}" class="{{ request()->routeIs('admin.parkir.*') ? 'active' : '' }}">Data Parkir</a>
        <a href="{{ route('admin.parkir.pdf') }}" target="_blank">Laporan PDF</a>
    </div>

    {{-- Konten --}}
    <div class="content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

        <footer class="text-center text-muted border-top mt-5 pt-3">
            <small>&copy; {{ date('Y') }} UNPAM, All rights reserved.</small>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    @yield('scripts')
</body>
</html>
