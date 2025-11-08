@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Flash message --}}
    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-md bg-red-50 p-4 text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Daftar Project</h1>
        <form method="GET" action="{{ route('user.project.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $q }}"
                   placeholder="Cari nama/kriteria/jurusan…"
                   class="rounded-md border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500"/>
            <button class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Cari
            </button>
        </form>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">No</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Nama Mitra</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Jumlah Kuota</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Kriteria</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Jurusan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($partners as $partner)
                    @php
                        $total = (int)($partner->quota_total ?? 0);
                        $used  = (int)($partner->quota_used ?? 0);
                        $remain = max(0, $total - $used);
                        $quotaLabel = $remain < 1 ? 'Kuota Habis' : $remain;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 align-top">{{ ($partners->currentPage()-1)*$partners->perPage() + $loop->iteration }}</td>
                        <td class="px-4 py-3 align-top">
                            <div class="font-medium text-gray-900">{{ $partner->name }}</div>
                        </td>
                        <td class="px-4 py-3 align-top">
                            @if ($remain < 1)
                                <span class="rounded-md bg-red-100 px-2 py-1 text-xs font-semibold text-red-700">Kuota Habis</span>
                            @else
                                <span class="rounded-md bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">
                                    {{ $remain }} / {{ $total }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 align-top">
                            <span class="text-gray-700">{{ $partner->criteria }}</span>
                        </td>
                        <td class="px-4 py-3 align-top">
                            <span class="text-gray-700">{{ $partner->major }}</span>
                        </td>
                        <td class="px-4 py-3 align-top">
                            <div class="flex gap-2">
                                <a href="{{ route('user.project.show', $partner) }}"
                                   class="rounded-md border border-blue-600 px-3 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50">
                                    🛈 Detail
                                </a>

                                <form action="{{ route('user.project.apply', $partner) }}" method="POST"
                                      onsubmit="return confirm('Ajukan ke mitra ini?')">
                                    @csrf
                                    <button
                                        @disabled($remain < 1)
                                        class="rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-gray-300">
                                        ⤴ Ajukan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data mitra.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $partners->links() }}
    </div>
</div>
@endsection
