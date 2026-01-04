@extends('layouts.layout')

@section('title', 'Manajemen Klub')

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Klub</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola semua klub yang terdaftar dalam sistem.</p>
        </div>
        <a href="{{ route('super.clubs.management.create') }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-colors flex items-center gap-2 w-fit">
            <i class="fas fa-plus"></i> Tambah Klub
        </a>
    </div>

    {{-- Search Box --}}
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('super.clubs.management.index') }}" method="GET" class="flex gap-3">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari klub berdasarkan nama, email, provinsi, atau kota..." class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold transition-colors flex items-center gap-2">
                <i class="fas fa-search"></i> Cari
            </button>
            @if($search)
            <a href="{{ route('super.clubs.management.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-bold transition-colors flex items-center gap-2">
                <i class="fas fa-redo"></i> Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex gap-3">
        <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-emerald-700">Berhasil</h4>
            <p class="text-sm text-emerald-600 mt-1">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex gap-3">
        <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-red-700">Error</h4>
            <p class="text-sm text-red-600 mt-1">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Klub</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Provinsi</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Kota</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Email</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($clubs as $club)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($club->logo_url)
                                    <img src="{{ asset('storage/'.$club->logo_url) }}" alt="{{ $club->name }}" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center text-red-600 font-bold text-sm">
                                        {{ substr($club->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="font-semibold text-slate-700">{{ $club->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $club->province ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $club->city ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $club->email }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('super.clubs.management.show', $club->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-100 font-bold text-xs transition-colors" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('super.clubs.management.destroy', $club->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus klub ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 font-bold text-xs transition-colors" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500 font-semibold">Belum ada klub terdaftar</p>
                                <a href="{{ route('super.clubs.management.create') }}" class="mt-3 text-sm text-red-600 font-bold hover:underline">
                                    Tambah klub pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination Section --}}
    @if($clubs->hasPages())
    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-sm text-gray-500">
            Showing <span class="font-bold">{{ $clubs->firstItem() }}</span> to <span class="font-bold">{{ $clubs->lastItem() }}</span> of <span class="font-bold">{{ $clubs->total() }}</span> clubs
        </div>
        
        <div class="flex items-center gap-2">
            {{-- Previous Button --}}
            @if($clubs->onFirstPage())
                <button disabled class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-left"></i>
                </button>
            @else
                <a href="{{ $clubs->previousPageUrl() }}" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            {{-- Page Numbers --}}
            @php
                $pages = $clubs->getUrlRange(1, $clubs->lastPage());
            @endphp
            @foreach($pages as $page => $url)
                @if($page == $clubs->currentPage())
                    <button disabled class="px-3 py-2 bg-red-600 text-white rounded-lg font-bold">{{ $page }}</button>
                @else
                    <a href="{{ $url }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next Button --}}
            @if($clubs->hasMorePages())
                <a href="{{ $clubs->nextPageUrl() }}" class="px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <button disabled class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                    <i class="fas fa-chevron-right"></i>
                </button>
            @endif
        </div>
    </div>
    @endif
</div>
@endsection
