@extends('layouts.layout')

@section('title', 'Edit Profil Institusi')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <a href="{{ route('institution.profile.show') }}" class="text-gray-600 hover:text-primary transition-colors">
                    <i class="fas fa-arrow-left text-2xl"></i>
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Edit Profil Institusi</h1>
                    <p class="text-gray-600 mt-1">Perbarui informasi institusi Anda</p>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3 mt-1"></i>
                    <div class="flex-1">
                        <p class="font-semibold text-red-800 mb-2">Terjadi kesalahan!</p>
                        <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form Card -->
        <form action="{{ route('institution.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            @csrf
            @method('PUT')

            <!-- Card Header -->
            <div class="bg-gradient-to-br from-primary to-red-800 p-8">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-university text-primary text-3xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-1">Informasi Institusi</h2>
                        <p class="text-red-100">Lengkapi data institusi Anda dengan benar</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="p-8">
                <div class="space-y-6">

                    <!-- Nama Institusi -->
                    <div class="group">
                        <label for="name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-school text-primary"></i>
                            Nama Institusi
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name"
                               name="name" 
                               value="{{ old('name', $institution->name) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('name') border-red-500 @enderror"
                               placeholder="Masukkan nama institusi">
                        @error('name')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tipe Institusi -->
                    <div class="group">
                        <label for="type" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-building text-primary"></i>
                            Tipe Institusi
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="type"
                                    name="type" 
                                    required
                                    class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all appearance-none bg-white @error('type') border-red-500 @enderror">
                                <option value="">-- Pilih Tipe Institusi --</option>
                                <option value="sekolah" @if(old('type', $institution->type) === 'sekolah') selected @endif>🏫 Sekolah</option>
                                <option value="universitas" @if(old('type', $institution->type) === 'universitas') selected @endif>🎓 Universitas</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                        @error('type')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Telepon -->
                    <div class="group">
                        <label for="phone" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-phone text-primary"></i>
                            Telepon
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" 
                               id="phone"
                               name="phone" 
                               value="{{ old('phone', $institution->phone) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('phone') border-red-500 @enderror"
                               placeholder="081234567890">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="group">
                        <label for="email" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-envelope text-primary"></i>
                            Email
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email"
                               name="email" 
                               value="{{ old('email', $institution->email) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('email') border-red-500 @enderror"
                               placeholder="email@institusi.ac.id">
                        @error('email')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="group">
                        <label for="address" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            Alamat Lengkap
                            <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address"
                                  name="address" 
                                  rows="4"
                                  required
                                  class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all resize-none @error('address') border-red-500 @enderror"
                                  placeholder="Masukkan alamat lengkap institusi">{{ old('address', $institution->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Foto Profil -->
                    <div class="group">
                        <label for="profile_photo" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-image text-primary"></i>
                            Foto Profil
                        </label>
                        <div class="flex items-center gap-4">
                            @if($institution->profile_photo)
                                <div id="profile-photo-preview" class="w-24 h-24 rounded-lg overflow-hidden shadow-md border-2 border-gray-200">
                                    <img src="{{ asset('storage/' . $institution->profile_photo) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div id="profile-photo-preview" class="w-24 h-24 rounded-lg bg-gray-100 flex items-center justify-center border-2 border-dashed border-gray-300">
                                    <i class="fas fa-image text-gray-400 text-2xl"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <label for="profile_photo" class="block">
                                    <input type="file" 
                                           id="profile_photo"
                                           name="profile_photo" 
                                           accept="image/*"
                                           class="hidden"
                                           onchange="previewImage(event)">
                                    <div class="px-4 py-3 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-primary hover:bg-primary/5 transition-all text-center">
                                        <i class="fas fa-cloud-upload-alt text-primary text-xl mb-2"></i>
                                        <p class="text-sm font-semibold text-gray-700">Klik untuk upload</p>
                                        <p class="text-xs text-gray-500">PNG, JPG, JPEG (Max 2MB)</p>
                                    </div>
                                </label>
                                <p id="file-name" class="text-sm text-gray-600 mt-2"></p>
                            </div>
                        </div>
                        @error('profile_photo')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-8"></div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <button type="submit" 
                            class="bg-primary hover:bg-red-700 text-white px-6 py-4 rounded-lg font-semibold transition-all shadow-md hover:shadow-xl flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <i class="fas fa-save"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <a href="{{ route('institution.profile.show') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-4 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                </div>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-6 rounded-lg shadow-sm">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                </div>
                <div>
                    <h5 class="font-bold text-blue-900 mb-2 text-lg">Informasi Penting</h5>
                    <ul class="text-blue-800 leading-relaxed space-y-1 list-disc list-inside">
                        <li>Pastikan data institusi yang dimasukkan sesuai dengan dokumen resmi</li>
                        <li>Field yang bertanda <span class="text-red-500 font-bold">*</span> wajib diisi</li>
                        <li>Email yang digunakan akan menjadi kontak utama untuk komunikasi resmi</li>
                        <li>Perubahan data akan langsung tersimpan setelah Anda klik "Simpan"</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Focus animation */
    input:focus, 
    textarea:focus,
    select:focus {
        transform: translateY(-2px);
    }
    
    /* Button hover animation */
    button[type="submit"]:hover, 
    a[href]:hover {
        transition: all 0.3s ease;
    }
    
    /* Label icon hover */
    .group:hover label i {
        transform: scale(1.1);
        transition: transform 0.2s ease;
    }
    
    /* Input placeholder */
    input::placeholder,
    textarea::placeholder {
        color: #9ca3af;
    }
    
    /* Custom select arrow */
    select {
        background-image: none;
    }
</style>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const fileName = document.getElementById('file-name');
        
        if (file) {
            // Check file size (2MB = 2097152 bytes)
            if (file.size > 2097152) {
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                event.target.value = '';
                fileName.textContent = '';
                return;
            }

            // Show file name
            fileName.textContent = 'File: ' + file.name;

            // Preview image
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgContainer = document.querySelector('[id="profile-photo-preview"]');
                if (imgContainer) {
                    imgContainer.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">`;
                }
            };
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection