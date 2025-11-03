@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Tambah Project Baru</h2>

    <a href="{{ route('admin.projects.index') }}" class="text-blue-500 underline">← Kembali ke Daftar Project</a>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mt-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.projects.store') }}" method="POST" class="mt-6 bg-white p-6 rounded shadow-md">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Judul Project</label>
            <input type="text" name="judul" class="border border-gray-300 rounded w-full p-2" value="{{ old('judul') }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="deskripsi" class="border border-gray-300 rounded w-full p-2" rows="4" required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Kuota</label>
            <input type="number" name="kuota" class="border border-gray-300 rounded w-full p-2" value="{{ old('kuota') }}" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Persyaratan (Opsional)</label>
            <input type="text" name="persyaratan" class="border border-gray-300 rounded w-full p-2" value="{{ old('persyaratan') }}">
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block font-semibold mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="border border-gray-300 rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-semibold mb-2">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="border border-gray-300 rounded w-full p-2" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-2">Status</label>
            <select name="status" class="border border-gray-300 rounded w-full p-2">
                <option value="dibuka">Dibuka</option>
                <option value="ditutup">Ditutup</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Simpan Project
        </button>
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Simpan Project
            </button>
        </div>        
    </form>
</div>
@endsection
