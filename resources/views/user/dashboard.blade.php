@extends('layouts.user')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container">
    <h3 class="fw-bold text-primary mb-4">Selamat Datang, {{ Auth::user()->name ?? 'Mahasiswa' }} 👋</h3>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">Status Magang</h5>
                    <p class="card-text">Anda saat ini terdaftar pada program magang Dinas Kominfo.</p>
                    <span class="badge bg-success">Aktif</span>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary">Informasi Terbaru</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">📢 Pengumpulan laporan akhir dibuka hingga <b>15 Desember 2025</b>.</li>
                        <li class="list-group-item">📅 Jadwal presentasi magang akan diumumkan melalui email.</li>
                        <li class="list-group-item">💬 Hubungi admin bila ada kendala login atau data.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
