@extends('layouts.layout')

@section('title', 'Edit Profil Klub')

@section('content')
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <a href="{{ route('club.index') }}" class="text-gray-600 hover:text-primary transition-colors">
                    <i class="fas fa-arrow-left text-2xl"></i>
                </a>
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Edit Profil Klub</h1>
                    <p class="text-gray-600 mt-1">Perbarui informasi klub Anda</p>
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
        <form action="{{ route('club.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            @csrf
            @method('PUT')

            <!-- Card Header -->
            <div class="bg-gradient-to-br from-primary to-red-800 p-8">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-swimmer text-primary text-3xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-1">Informasi Klub</h2>
                        <p class="text-red-100">Lengkapi data klub Anda dengan benar</p>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="p-8">
                <div class="space-y-6">

                    <!-- Nama Klub -->
                    <div class="group">
                        <label for="name" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-building text-primary"></i>
                            Nama Klub
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name"
                               name="name" 
                               value="{{ old('name', $club->name) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('name') border-red-500 @enderror"
                               placeholder="Masukkan nama klub">
                        @error('name')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Provinsi -->
                    <div class="group">
                        <label for="province" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-map-marked-alt text-primary"></i>
                            Provinsi
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="province"
                               name="province" 
                               value="{{ old('province', $club->province) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('province') border-red-500 @enderror"
                               placeholder="Contoh: KEPULAUAN RIAU">
                        @error('province')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kota -->
                    <div class="group">
                        <label for="city" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-city text-primary"></i>
                            Kota
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="city"
                               name="city" 
                               value="{{ old('city', $club->city) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('city') border-red-500 @enderror"
                               placeholder="Contoh: KABUPATEN NATUNA">
                        @error('city')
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
                               value="{{ old('phone', $club->phone) }}" 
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
                               value="{{ old('email', $club->email) }}" 
                               required
                               class="w-full px-4 py-3 text-base border-2 border-gray-200 rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-all @error('email') border-red-500 @enderror"
                               placeholder="email@contoh.com">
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
                                  placeholder="Masukkan alamat lengkap klub">{{ old('address', $club->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logo Klub -->
                    <div class="group">
                        <label for="logo_url" class="flex items-center gap-2 text-sm font-semibold text-gray-700 mb-3">
                            <i class="fas fa-image text-primary"></i>
                            Logo Klub
                        </label>
                        <div class="space-y-5">
                            <!-- Current Logo Preview -->
                            @if($club->logo_url)
                                <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border-2 border-blue-100 shadow-sm">
                                    <div class="flex-shrink-0">
                                        <div class="flex items-center justify-center w-20 h-20 bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                                            <img src="{{ asset($club->logo_url) }}" alt="{{ $club->name }}" class="w-full h-full object-contain p-1">
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-sm font-semibold text-gray-700 mb-1">Logo Saat Ini</p>
                                        <p class="text-xs text-gray-500">Unggah logo baru untuk mengganti</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Upload Input -->
                            <div class="upload-container relative border-2 border-dashed border-gray-300 rounded-xl p-8 transition-all duration-300 hover:border-primary hover:bg-primary/5 cursor-pointer"
                                 ondrop="handleDrop(event)"
                                 ondragover="handleDragOver(event)"
                                 ondragleave="handleDragLeave(event)">
                                <input type="file" 
                                       id="logo_url"
                                       name="logo_url" 
                                       accept="image/*"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       onchange="previewLogo(event)">
                                
                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="mb-3 text-4xl text-primary/40">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <p class="text-base font-semibold text-gray-700 mb-1">Unggah Logo Klub</p>
                                    <p class="text-sm text-gray-500">Drag & drop atau klik untuk memilih file</p>
                                </div>
                            </div>
                            
                            <!-- Preview -->
                            <div id="logoPreview" class="hidden p-5 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border-2 border-green-100 shadow-sm">
                                <p class="text-sm font-semibold text-gray-700 mb-4 flex items-center gap-2">
                                    <span class="text-green-600"><i class="fas fa-check-circle"></i></span>
                                    Pratinjau Logo Baru
                                </p>
                                <div class="flex items-center justify-center bg-white rounded-lg p-4 border border-gray-200 shadow-sm">
                                    <img id="previewImage" src="" alt="Preview" class="max-w-full max-h-40 object-contain">
                                </div>
                            </div>
                            
                            <!-- Info Box -->
                            <div class="flex items-start gap-3 p-4 bg-amber-50 rounded-lg border border-amber-200">
                                <div class="flex-shrink-0 text-amber-600 mt-0.5">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-amber-700">
                                        <span class="font-semibold">Format:</span> JPG, PNG, GIF | 
                                        <span class="font-semibold">Ukuran Max:</span> 5MB
                                    </p>
                                </div>
                            </div>
                        </div>
                        @error('logo_url')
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
                    <a href="{{ route('club.index') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-4 rounded-lg font-semibold transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 hover:-translate-y-0.5">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                </div>
            </div>
        </form>

        <!-- Info Box -->
        <div class="mt-8 bg-amber-50 border-l-4 border-amber-500 p-6 rounded-lg shadow-sm">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-amber-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-info-circle text-white"></i>
                    </div>
                </div>
                <div>
                    <h5 class="font-bold text-amber-900 mb-2 text-lg">Perhatian</h5>
                    <ul class="text-amber-800 leading-relaxed space-y-1 list-disc list-inside">
                        <li>Pastikan data yang Anda masukkan akurat dan sesuai dengan dokumen resmi</li>
                        <li>Field yang bertanda <span class="text-red-500 font-bold">*</span> wajib diisi</li>
                        <li>Perubahan data akan langsung tersimpan setelah Anda klik tombol "Simpan"</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Focus animation */
    input:focus, textarea:focus {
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
    
    /* Upload container drag-over state */
    .upload-container.drag-over {
        @apply border-primary bg-primary/10;
    }
</style>

<script>
    function previewLogo(event) {
        const file = event.target.files[0];
        const previewDiv = document.getElementById('logoPreview');
        const previewImage = document.getElementById('previewImage');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewDiv.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewDiv.classList.add('hidden');
        }
    }
    
    // Drag and drop functionality
    const fileInput = document.getElementById('logo_url');
    const uploadContainer = document.querySelector('.upload-container');
    
    function handleDragOver(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.add('drag-over');
    }
    
    function handleDragLeave(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('drag-over');
    }
    
    function handleDrop(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('drag-over');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            previewLogo({ target: fileInput });
        }
    }
    
    // Click to upload
    uploadContainer.addEventListener('click', () => {
        fileInput.click();
    });
</script>
@endsection