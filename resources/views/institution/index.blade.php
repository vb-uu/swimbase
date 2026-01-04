@extends('layouts.layout')

@section('title', 'Institution Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- Welcome Header --}}
        <div class="mb-8">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl shadow-xl p-8 text-white">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        {{-- Institution Avatar --}}
                        @if($institution->profile_photo)
                            <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg border-2 border-white/30 overflow-hidden">
                                <img src="{{ asset('storage/' . $institution->profile_photo) }}" alt="{{ $institution->name }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center shadow-lg border-2 border-white/30">
                                <span class="text-4xl font-bold">{{ strtoupper(substr($institution->name ?? 'I', 0, 1)) }}</span>
                            </div>
                        @endif
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ $institution->name ?? 'Institusi' }}!</h1>
                            <p class="text-indigo-100">Kelola institusi dan atlet dengan mudah</p>
                        </div>
                    </div>
                    <a href="{{ route('institution.profile.edit') }}" class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-xl hover:bg-indigo-50 transition-all shadow-lg hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>Edit Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            {{-- Total Athletes --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-indigo-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Atlet</p>
                        <p class="text-4xl font-bold text-gray-900 mt-2">{{ $my_athletes ?? 0 }}</p>
                    </div>
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-2xl">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            {{-- Institution Location --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-green-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Lokasi Institusi</p>
                        <p class="text-lg font-bold text-gray-900 mt-2">{{ $institution->city ?? 'Tidak diisi' }}</p>
                        <p class="text-sm text-gray-500">{{ $institution->province ?? 'Provinsi' }}</p>
                    </div>
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 text-2xl">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                </div>
            </div>

            {{-- Contact Info --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 border-t-4 border-purple-500 hover:shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Kontak</p>
                        <p class="text-sm font-mono text-gray-900 mt-2">{{ $institution->phone ?? 'Tidak diisi' }}</p>
                        <p class="text-xs text-gray-500 mt-1 break-all">{{ $institution->email ?? 'email@example.com' }}</p>
                    </div>
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 text-2xl">
                        <i class="fas fa-phone"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-lightning-bolt text-yellow-500"></i>
                Aksi Cepat
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Add Athlete --}}
                <a href="{{ route('institution.athlete.create') }}" class="group bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all border-l-4 border-indigo-500">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-indigo-100 rounded-xl group-hover:bg-indigo-200 flex items-center justify-center text-indigo-600 text-2xl transition-all">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-lg">Tambah Atlet Baru</h3>
                            <p class="text-gray-600 text-sm">Daftarkan atlet ke dalam institusi</p>
                        </div>
                    </div>
                </a>
                {{-- View Athletes --}}
                <a href="{{ route('institution.athlete.index') }}" class="group bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all border-l-4 border-green-500">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-green-100 rounded-xl group-hover:bg-green-200 flex items-center justify-center text-green-600 text-2xl transition-all">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-lg">Daftar Atlet</h3>
                            <p class="text-gray-600 text-sm">Kelola semua atlet institusi</p>
                        </div>
                    </div>
                </a>
                {{-- Edit Profile --}}
                <a href="{{ route('institution.profile.edit') }}" class="group bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl hover:-translate-y-1 transition-all border-l-4 border-purple-500">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-purple-100 rounded-xl group-hover:bg-purple-200 flex items-center justify-center text-purple-600 text-2xl transition-all">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-lg">Pengaturan Institusi</h3>
                            <p class="text-gray-600 text-sm">Update informasi institusi</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Institution Details Section --}}
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                <i class="fas fa-info-circle text-indigo-500"></i>
                Informasi Institusi
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Nama Institusi</p>
                        <p class="text-lg font-semibold text-gray-900 p-4 bg-gray-50 rounded-xl">{{ $institution->name ?? 'Tidak diisi' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Email</p>
                        <p class="text-base text-gray-900 p-4 bg-gray-50 rounded-xl break-all">{{ $institution->email ?? 'Tidak diisi' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Telepon</p>
                        <p class="text-lg font-semibold text-gray-900 p-4 bg-gray-50 rounded-xl">{{ $institution->phone ?? 'Tidak diisi' }}</p>
                    </div>
                </div>
                <div class="space-y-6">
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Provinsi</p>
                        <p class="text-lg font-semibold text-gray-900 p-4 bg-gray-50 rounded-xl">{{ $institution->province ?? 'Tidak diisi' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Kota</p>
                        <p class="text-lg font-semibold text-gray-900 p-4 bg-gray-50 rounded-xl">{{ $institution->city ?? 'Tidak diisi' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm font-medium mb-2">Alamat</p>
                        <p class="text-base text-gray-900 p-4 bg-gray-50 rounded-xl">{{ $institution->address ?? 'Tidak diisi' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-600 text-sm">
            <p>© 2026 Swim Base Indonesia. Kelola institusi Anda dengan mudah.</p>
        </div>
    </div>
</div>

<style>
    * { transition: all 0.3s ease; }
    .group { position: relative; }
    .group::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(0,0,0,0.05)); border-radius: 1rem; opacity: 0; transition: opacity 0.3s ease; }
    .group:hover::before { opacity: 1; }
</style>
@endsection