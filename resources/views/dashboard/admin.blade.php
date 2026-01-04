@extends('layouts.layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-6 space-y-6">
    
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
            <p class="text-slate-500 mt-1">Selamat datang, {{ auth()->guard('admin')->user()->name }}!</p>
        </div>
        <div class="flex items-center gap-4">
            @php $admin = auth()->guard('admin')->user(); @endphp
            @if($admin->profile_photo_path)
                <img src="{{ asset('storage/' . $admin->profile_photo_path) }}" alt="Profile" class="w-12 h-12 rounded-full object-cover border-2 border-blue-300 shadow-md">
            @else
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-lg">
                    {{ substr($admin->name, 0, 1) }}
                </div>
            @endif
            <a href="{{ route('admin.profile.show') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold text-sm transition-colors flex items-center gap-2">
                <i class="fas fa-user-circle"></i> Profil
            </a>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm">Total Events</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2">0</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600 text-xl">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm">Total Kategori</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2">0</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center text-green-600 text-xl">
                    <i class="fas fa-list"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-600 text-sm">Akses</p>
                    <p class="text-3xl font-bold text-slate-800 mt-2">Penuh</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 text-xl">
                    <i class="fas fa-shield-alt"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Area --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        <h2 class="text-xl font-bold text-slate-800 mb-4">Menu Utama</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('admin.event.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-all group">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800">Kelola Event</h3>
                        <p class="text-sm text-slate-500">Buat dan kelola event lomba</p>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-blue-600 transition-colors"></i>
                </div>
            </a>

            <a href="{{ route('kategori.index') }}" class="p-4 border border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all group">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800">Kelola Kategori</h3>
                        <p class="text-sm text-slate-500">Atur kategori perlombaan</p>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400 group-hover:text-green-600 transition-colors"></i>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
