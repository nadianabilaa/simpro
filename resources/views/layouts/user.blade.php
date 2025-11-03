<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Mahasiswa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            color: #333;
            font-family: 'Segoe UI', sans-serif;
        }
        .sidebar {
            background-color: #0056b3;
            color: white;
            min-height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 60px;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #00449e;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
        }
        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1000;
        }
        .navbar .navbar-brand {
            color: #0056b3;
            font-weight: bold;
        }
        .profile-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-box img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }
        .profile-box h6 {
            margin-top: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="profile-box">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Mahasiswa') }}" alt="Foto Profil">
            <h6>{{ Auth::user()->name ?? 'Mahasiswa' }}</h6>
            <p class="small text-white-50">{{ Auth::user()->email ?? '' }}</p>
        </div>

        <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        <a href="{{ route('user.profile') }}" class="{{ request()->routeIs('user.profile') ? 'active' : '' }}">👤 Profil</a>
        <a href="{{ route('user.projects') }}" class="{{ request()->routeIs('user.projects') ? 'active' : '' }}">📁 Project</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn w-100 text-start text-white mt-2" style="background: none; border: none;">🚪 Keluar</button>
        </form>
    </div>

    {{-- Navbar --}}
    <nav class="navbar navbar-light">
        <div class="container-fluid">
            <span class="navbar-brand">Sistem Magang DINKOMINFO</span>
        </div>
    </nav>

    {{-- Konten --}}
    <div class="content mt-5 pt-3">
        @yield('content')
    </div>

</body>
</html>
