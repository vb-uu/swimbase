@extends('layouts.layout')

@section('title', 'Profil Institusi')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <a href="{{ route('institution.dashboard') }}" class="text-gray-600 hover:text-primary transition-colors">
                    <i class="fas fa-arrow-left text-2xl"></i>
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Profil Institusi</h1>
                    <p class="text-gray-600 mt-1">Informasi detail institusi Anda</p>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 text-xl mr-3 mt-1"></i>
                    <div class="flex-1">
                        <p class="font-semibold text-green-800">Berhasil!</p>
                        <p class="text-green-700 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            
            <!-- Card Header -->
            <div class="bg-gradient-to-br from-primary to-red-800 p-8">
                <div class="flex items-center gap-4">
                    @if($institution->profile_photo)
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg overflow-hidden border-4 border-white">
                            <img src="{{ asset('storage/' . $institution->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg border-4 border-white">
                            <i class="fas fa-university text-primary text-3xl"></i>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-1">{{ $institution->name }}</h2>
                        <p class="text-red-100">{{ ucfirst($institution->type) }}</p>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-8">
                <div class="space-y-6">

                    <!-- Nama Institusi -->
                    <div class="border-b border-gray-200 pb-6">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-school text-primary"></i>
                            Nama Institusi
                        </label>
                        <p class="text-lg font-semibold text-gray-900">{{ $institution->name }}</p>
                    </div>

                    <!-- Tipe Institusi -->
                    <div class="border-b border-gray-200 pb-6">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-building text-primary"></i>
                            Tipe Institusi
                        </label>
                        <p class="text-lg font-semibold text-gray-900">
                            @if($institution->type === 'sekolah')
                                🏫 Sekolah
                            @elseif($institution->type === 'universitas')
                                🎓 Universitas
                            @else
                                {{ ucfirst($institution->type) }}
                            @endif
                        </p>
                    </div>

                    <!-- Telepon -->
                    <div class="border-b border-gray-200 pb-6">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-phone text-primary"></i>
                            Telepon
                        </label>
                        <p class="text-lg font-semibold text-gray-900">{{ $institution->phone }}</p>
                    </div>

                    <!-- Email -->
                    <div class="border-b border-gray-200 pb-6">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-envelope text-primary"></i>
                            Email
                        </label>
                        <p class="text-lg font-semibold text-gray-900">{{ $institution->email }}</p>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            Alamat Lengkap
                        </label>
                        <p class="text-gray-700 leading-relaxed">{{ $institution->address }}</p>
                    </div>

                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-8"></div>

                <!-- Action Button -->
                <div class="flex gap-4">
                    <a href="{{ route('institution.profile.edit') }}" 
                       class="flex-1 bg-primary hover:bg-red-700 text-white px-6 py-4 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <i class="fas fa-edit"></i>
                        <span>Edit Profil</span>
                    </a>
                    <a href="{{ route('institution.dashboard') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-4 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg shadow-sm">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                </div>
                <div>
                    <h5 class="font-bold text-blue-900 mb-2 text-lg">Informasi Profil</h5>
                    <ul class="text-blue-800 leading-relaxed space-y-1 list-disc list-inside">
                        <li>Informasi profil institusi ditampilkan di halaman ini</li>
                        <li>Untuk mengubah data profil, klik tombol "Edit Profil"</li>
                        <li>Semua perubahan akan tersimpan setelah dikonfirmasi</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Custom styling */
    .group:hover label i {
        transform: scale(1.1);
        transition: transform 0.2s ease;
    }
</style>
@endsection
