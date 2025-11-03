<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Booking Project DINKOMINFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif;">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                DINKOMINFO Banyumas
            </a>
            <div class="d-flex">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @else
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @endif
                @endguest
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="py-5 text-center bg-light">
        <div class="container">
            <h1 class="fw-bold mb-3">Selamat Datang di Sistem Booking Project</h1>
            <p class="lead mb-4">
                Platform resmi Dinas Komunikasi dan Informatika Kabupaten Banyumas untuk mempermudah mahasiswa dalam mendaftar dan mengelola project magang.
            </p>
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar Sekarang</a>
        </div>
    </section>

    {{-- About Section --}}
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Tentang Sistem Ini</h2>
            <p class="text-center text-muted">
                Sistem ini dibuat untuk mempermudah koordinasi dan transparansi antara mahasiswa dan DINKOMINFO dalam pelaksanaan project magang, 
                mulai dari proses pendaftaran hingga pelaporan hasil akhir.
            </p>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="text-center py-3 bg-light border-top">
        <small>© 2025 Dinas Komunikasi dan Informatika Kabupaten Banyumas</small>
    </footer>

</body>
</html>
