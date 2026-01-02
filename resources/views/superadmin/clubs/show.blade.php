@extends('layouts.layout')

@section('title', 'Detail Klub - ' . $club->name)

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Klub</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $club->name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('super.clubs.management.edit', $club->id) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 font-bold text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('super.clubs.management.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Logo & Banner --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                @if($club->banner_url)
                    <div class="h-40 overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/'.$club->banner_url) }}" alt="Banner" class="w-full h-full object-cover">
                    </div>
                @endif
                
                <div class="p-6">
                    <div class="flex items-end gap-4 mb-6">
                        @if($club->logo_url)
                            <img src="{{ asset('storage/'.$club->logo_url) }}" alt="Logo" class="w-20 h-20 rounded-lg object-cover border-4 border-white shadow-lg -mt-12">
                        @else
                            <div class="w-20 h-20 rounded-lg bg-red-100 flex items-center justify-center text-red-600 font-bold text-3xl border-4 border-white shadow-lg -mt-12">
                                {{ substr($club->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">{{ $club->name }}</h2>
                            <p class="text-sm text-gray-500">{{ $club->city }}, {{ $club->province }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                            <i class="fas fa-map-pin text-red-600 mt-1"></i>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Lokasi</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $club->address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 pb-4 border-b border-gray-100">
                            <i class="fas fa-phone text-red-600 mt-1"></i>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Telepon</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $club->phone }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-envelope text-red-600 mt-1"></i>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase">Email</p>
                                <p class="text-sm text-gray-700 mt-1">{{ $club->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-6">
            {{-- Info Card --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-4">Informasi Klub</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-500 font-medium">Status</p>
                        <p class="text-gray-700 mt-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-gray-500 font-medium">Terdaftar Sejak</p>
                        <p class="text-gray-700 mt-1">{{ $club->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-gray-500 font-medium">Terakhir Diubah</p>
                        <p class="text-gray-700 mt-1">{{ $club->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            {{-- Action Card --}}
            <div class="bg-red-50 rounded-3xl border border-red-200 p-6">
                <h3 class="font-bold text-red-700 mb-4">Aksi Klub</h3>
                <form action="{{ route('super.clubs.management.destroy', $club->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus klub ini? Data tidak dapat dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i> Hapus Klub
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
