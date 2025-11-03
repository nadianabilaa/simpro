<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Booking Kominfo') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-white text-gray-800">

    <!-- Top Navigation Bar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/logo-kominfo.png') }}" alt="Logo" class="h-8 w-auto">
                </a>
                <span class="font-semibold text-blue-700 text-lg">Admin Panel</span>
            </div>

            <div class="flex items-center space-x-6">
                <a href="{{ route('admin.dashboard') }}" class="text-blue-700 font-medium hover:text-blue-900">Dashboard</a>
                <a href="{{ route('admin.mahasiswa.index') }}" class="text-gray-600 hover:text-blue-600">Kelola Mahasiswa</a>
                <a href="{{ route('admin.data.index') }}" class="text-gray-600 hover:text-blue-600">Kelola Data</a>
                <a href="{{ route('admin.laporan.index') }}" class="text-gray-600 hover:text-blue-600">Laporan</a>
            </div>

            <!-- User Dropdown -->
            <div class="flex items-center space-x-3">
                <div class="text-gray-700 font-medium">{{ Auth::user()->name ?? 'Admin' }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="pt-20 px-6">
        @yield('content')
    </main>

</body>
</html>
