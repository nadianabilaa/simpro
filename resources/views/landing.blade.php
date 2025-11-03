<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Booking Project DINKOMINFO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
          .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 10000;
            font-size: 1.7rem;
            letter-spacing: 1px;
            position: relative;
            color:rgba(0, 137, 255, 0.42);
            text-shadow: 1px 1px 2px rgba(0,0,0,0.25);
            transition: all 0.3s ease-in-out;
        }

        .navbar-brand:hover {
            text-shadow: 2px 2px 5px rgba(0,0,0,0.35);
            transform: translateY(-1px);
        }
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #007bff, #00a8ff);
            color: white;
            padding: 120px 0;
        }
        .hero h1 {
            font-weight: 700;
        }
        .hero p {
            font-size: 1.1rem;
        }
        .btn-main {
            background-color:rgba(4, 44, 74, 0.68);
            border: none;
            color: whitesmoke;
            font-weight: 700;
        }
        .btn-main:hover {
            background-color:rgba(0, 123, 224, 0.51);
        }
    </style>
</head>
<body>


    <style>
        /* Style khusus brand text */
        .brand-text {
            font-family: 'Montserrat', sans-serif; /* Modern & formal */
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #0b4f91;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.25);
            transition: all 0.3s ease-in-out;
        }
    
        .brand-text:hover {
            text-shadow: 2px 2px 5px rgba(0,0,0,0.35);
            transform: translateY(-1px);
        }
    </style>
    
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
                <img src="{{ asset('images/Lambang_Kabupaten_Banyumas.png') }}" 
                     alt="Logo Dinkominfo"
                     style="height: 32px; width: 32px; margin-right: 10px;">
                <span class="brand-text">SIMPRO</span>
            </a>
            
      
            <div class="d-flex">
                @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @else
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary me-2">Dashboard Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary me-2">Dashboard</a>
                    @endif
        
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-secondary">Logout</button>
                </form>
            @endguest
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-5 fw-bold mb-3">Selamat Datang di Sistem Booking Project</h1>
            <p class="lead mb-4">Platform resmi DINKOMINFO Banyumas untuk pendaftaran dan pengelolaan project mahasiswa.</p>
            <a href="{{ route('register') }}" class="btn btn-main btn-lg px-4">Daftar Sekarang</a>
        </div>
    </section>

    {{-- Section Project --}}
    <section class="py-5 text-center">
        <div class="container">
            <h2 class="fw-bold mb-4 text-primary">Mengapa Menggunakan Sistem Ini?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary">Pendaftaran Mudah</h5>
                            <p class="text-muted">Mahasiswa dapat mendaftar dan memilih project dengan cepat dan mudah.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary">Transparan</h5>
                            <p class="text-muted">Semua informasi project tersedia secara terbuka untuk mahasiswa.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary">Terintegrasi</h5>
                            <p class="text-muted">Data mahasiswa dan project dikelola langsung oleh DINKOMINFO Banyumas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="text-center py-4 bg-light border-top mt-5">
        <small>© 2025 Dinas Komunikasi dan Informatika Kabupaten Banyumas</small>
    </footer>

</body>
</html>
