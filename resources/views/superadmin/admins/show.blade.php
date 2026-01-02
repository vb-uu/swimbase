@extends('layouts.layout')

@section('title', 'Detail Admin - ' . $admin->name)

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Admin</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $admin->name }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('super.admins.management.edit', $admin->id) }}" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 font-bold text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('super.admins.management.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white text-2xl font-bold">
                        {{ substr($admin->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">{{ $admin->name }}</h2>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-200 mt-1">
                            <i class="fas fa-shield-alt"></i> Admin Sistem
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <i class="fas fa-envelope text-red-600 text-lg"></i>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Email</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $admin->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-6">
            {{-- Info Card --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-4">Informasi Admin</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-500 font-medium">Status</p>
                        <p class="mt-1">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-gray-500 font-medium">Terdaftar Sejak</p>
                        <p class="text-gray-700 mt-1">{{ $admin->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-gray-500 font-medium">Terakhir Diubah</p>
                        <p class="text-gray-700 mt-1">{{ $admin->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>

            {{-- Action Card --}}
            <div class="bg-red-50 rounded-3xl border border-red-200 p-6">
                <h3 class="font-bold text-red-700 mb-4">Aksi Admin</h3>
                <form action="{{ route('super.admins.management.destroy', $admin->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini? Data tidak dapat dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i> Hapus Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
