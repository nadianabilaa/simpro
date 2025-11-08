<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Dinas Kominfo Banyumas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8faff;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .register-wrapper {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
        }

        .left-panel {
            flex: 1;
            min-height: 100vh;
            background: linear-gradient(135deg, #0b4f91, #007bff);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }

        .left-panel img {
            width: 90px;
            margin-bottom: 20px;
        }

        .left-panel h1 {
            font-weight: 700;
            font-size: 1.8rem;
        }

        .right-panel {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            position: relative;
        }

        .card {
            border: none;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-radius: 15px;
        }

        .card-title {
            color: #0b4f91;
            font-weight: 700;
            text-align: center;
        }

        .btn-primary {
            background-color: #0b4f91;
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #083a6f;
        }

        .btn-back {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: transparent;
            border: 1px solid #0b4f91;
            color: #0b4f91;
            font-weight: 500;
            padding: 6px 14px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-back:hover {
            background-color: #0b4f91;
            color: #fff;
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #0b4f91;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { flex: 1 1 100%; }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="left-panel">
        <img src="{{ asset('images/Lambang_Kabupaten_Banyumas.png') }}" alt="Logo Kominfo">
        <h1>Sistem Booking Project Dinas Komunikasi dan Informatika<br>Kabupaten Banyumas</h1>
        <p>Daftar untuk bergabung dan temukan berbagai project menarik di DINKOMINFO Banyumas.</p>
        <p class="mt-4 small opacity-75">
            © {{ date('Y') }} Dinas Komunikasi dan Informatika Kabupaten Banyumas<br>
            <a href="https://dinkominfo.banyumaskab.go.id" class="text-white text-decoration-underline" target="_blank">dinkominfo.banyumaskab.go.id</a>
        </p>
    </div>

    <div class="right-panel">
        <a href="{{ route('landing') }}" class="btn-back">← Kembali</a>

        <div class="card p-4">
            <h4 class="card-title mb-4">Buat Akun Baru</h4>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nama Lengkap" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" required>
                </div>

                <div class="mb-3 password-toggle">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    <i class="bi bi-eye" id="togglePassword"></i>
                </div>

                <div class="mb-3 password-toggle">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                    <i class="bi bi-eye" id="togglePasswordConfirm"></i>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Daftar Sekarang</button>

                <p class="text-center mt-3">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none text-primary">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.password-toggle i').forEach(icon => {
    icon.addEventListener('click', () => {
        const input = icon.previousElementSibling;
        const isPassword = input.getAttribute('type') === 'password';
        input.setAttribute('type', isPassword ? 'text' : 'password');
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
});
</script>

</body>
</html>