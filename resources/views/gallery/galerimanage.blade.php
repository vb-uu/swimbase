@extends('layouts.layout')

@section('title', 'Gallery Management')

@section('content')
<div class="min-h-screen pt-24 pb-12" style="background: linear-gradient(135deg, rgba(100, 100, 100, 0.7), rgba(0, 0, 0, 0.7)), url('/images/dashboard-swim.png'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="max-w-7xl mx-auto px-6">
        {{-- Header --}}
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-white mb-2">Gallery Management</h1>
                <p class="text-gray-400">Kelola foto dan galeri yang akan ditampilkan di halaman publik</p>
            </div>
            <a href="{{ route('gallery.create') }}" class="bg-primary hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-all flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Galeri
            </a>
        </div>

        {{-- Alert Messages --}}
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-emerald-500/20 border border-emerald-500 text-emerald-200 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Gallery List --}}
        @if ($galleries->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($galleries as $gallery)
                    <div class="bg-slate-100 rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transition-all">
                        {{-- Image --}}
                        <div class="relative h-48 bg-slate-700 overflow-hidden">
                            <img src="{{ asset($gallery->gambar) }}" alt="{{ $gallery->judul }}" class="w-full h-full object-cover">
                            <div class="absolute top-0 right-0 bg-primary text-white px-3 py-1 m-2 rounded text-xs font-semibold">
                                {{ $gallery->created_at->format('d/m/Y') }}
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-700 mb-3 truncate">{{ $gallery->judul }}</h3>
                            
                            @if ($gallery->deskripsi)
                                <p class="text-gray-700 text-sm mb-2 line-clamp-2">{{ $gallery->deskripsi }}</p>
                            @endif

                            @if ($gallery->keterangan)
                                <p class="text-gray-700 text-xs mb-4 line-clamp-1">
                                    <strong>Keterangan:</strong> {{ $gallery->keterangan }}
                                </p>
                            @endif

                            {{-- Actions --}}
                            <div class="flex gap-2 pt-4 border-t border-slate-700">
                                <a href="{{ route('gallery.edit', $gallery->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-3 rounded font-semibold text-sm transition-all text-center flex items-center justify-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('gallery.destroy', $gallery->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus galeri ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded font-semibold text-sm transition-all flex items-center justify-center gap-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $galleries->links() }}
            </div>
        @else
            <div class="bg-slate-800 rounded-lg p-12 text-center">
                <i class="fas fa-image text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-300 mb-2">Belum ada galeri</h3>
                <p class="text-gray-400 mb-6">Mulai dengan menambahkan foto baru ke galeri</p>
                <a href="{{ route('gallery.create') }}" class="bg-primary hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-all inline-flex items-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Galeri Pertama
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
