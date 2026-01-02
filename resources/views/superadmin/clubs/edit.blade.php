@extends('layouts.layout')

@section('title', 'Edit Klub - ' . $club->name)

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Edit Klub</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui informasi klub: {{ $club->name }}</p>
        </div>
        <a href="{{ route('super.clubs.management.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
        
        {{-- Error Messages --}}
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <div class="flex gap-3">
                <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                <div>
                    <h4 class="font-bold text-red-700">Validasi Error</h4>
                    <ul class="text-sm text-red-600 mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('super.clubs.management.update', $club->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Klub --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-building text-red-600 mr-1"></i> Nama Klub <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $club->name) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
            </div>

            {{-- Lokasi (3 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-map-pin text-red-600 mr-1"></i> Provinsi <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="province" value="{{ old('province', $club->province) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-city text-red-600 mr-1"></i> Kota/Kabupaten <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="city" value="{{ old('city', $club->city) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-envelope text-red-600 mr-1"></i> Email <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $club->email) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-map text-red-600 mr-1"></i> Alamat Lengkap <span class="text-red-600">*</span>
                </label>
                <textarea name="address" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">{{ old('address', $club->address) }}</textarea>
            </div>

            {{-- Phone --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-phone text-red-600 mr-1"></i> Nomor Telepon <span class="text-red-600">*</span>
                </label>
                <input type="text" name="phone" value="{{ old('phone', $club->phone) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
            </div>

            {{-- Password (Optional) --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-lock text-red-600 mr-1"></i> Password Baru
                </label>
                <input type="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Kosongkan jika tidak ingin mengubah">
                <p class="text-xs text-gray-500 mt-1">Minimal 6 karakter jika diisi</p>
            </div>

            {{-- Confirm Password --}}
            @if (old('password'))
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-check-circle text-red-600 mr-1"></i> Konfirmasi Password
                </label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Ulangi password">
            </div>
            @endif

            {{-- Logo & Banner (2 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Logo --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-image text-red-600 mr-1"></i> Logo Klub
                    </label>
                    @if($club->logo_url)
                        <div class="mb-3 p-3 bg-gray-50 rounded-lg flex items-center gap-3">
                            <img src="{{ asset('storage/'.$club->logo_url) }}" alt="Logo" class="w-12 h-12 rounded-lg object-cover">
                            <span class="text-sm text-gray-600">Logo saat ini</span>
                        </div>
                    @endif
                    <input type="file" name="logo" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG | Ukuran max: 2MB</p>
                </div>

                {{-- Banner --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-rectangle-landscape text-red-600 mr-1"></i> Banner Klub
                    </label>
                    @if($club->banner_url)
                        <div class="mb-3 p-3 bg-gray-50 rounded-lg">
                            <img src="{{ asset('storage/'.$club->banner_url) }}" alt="Banner" class="w-full h-20 rounded-lg object-cover">
                            <p class="text-sm text-gray-600 mt-2">Banner saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="banner" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG | Ukuran max: 5MB</p>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <a href="{{ route('super.clubs.management.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-amber-600 text-white rounded-lg hover:bg-amber-700 font-bold text-sm transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Perbarui Klub
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
