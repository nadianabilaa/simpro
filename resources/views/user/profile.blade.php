@extends('user.layout')

@section('title', 'Profile')

@section('content')
<div class="container">
    <h4 class="mb-4">Profile Saya</h4>

    <div class="card p-4">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Ubah Password <small>(kosongkan jika tidak ingin ganti)</small></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
