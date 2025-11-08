@extends('layouts.app')

@section('content')
<div class="p-6">
    <a href="{{ route('user.project.index') }}" class="text-blue-600">← Kembali</a>
    <h1 class="text-xl font-semibold mt-3 mb-2">{{ $partner->name }}</h1>
    <p>Jurusan: {{ $partner->major }}</p>
    <p>Sisa kuota: {{ $remaining }}</p>
</div>
@endsection
