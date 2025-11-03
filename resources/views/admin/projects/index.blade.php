@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-xl font-bold mb-4">Daftar Project</h1>
    <a href="{{ route('admin.projects.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Tambah Project</a>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-2 mt-3 rounded">{{ session('success') }}</div>
    @endif

    <table class="table-auto w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2">Judul</th>
                <th class="px-4 py-2">Kuota</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $p)
                <tr>
                    <td class="border px-4 py-2">{{ $p->judul }}</td>
                    <td class="border px-4 py-2">{{ $p->kuota }}</td>
                    <td class="border px-4 py-2">{{ ucfirst($p->status) }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('admin.projects.edit', $p) }}" class="text-blue-500">Edit</a> |
                        <form action="{{ route('admin.projects.destroy', $p) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus project ini?')" class="text-red-500">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
