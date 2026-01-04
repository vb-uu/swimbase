@extends('layouts.layout')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    
    .select2-container .select2-selection--single {
        height: 46px !important;
        border: 1px solid #e5e7eb !important; 
        border-radius: 0.75rem !important; 
        padding: 0.5rem 0.75rem !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px !important;
        right: 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #4b5563 !important; 
        padding-left: 2rem !important; 
        font-size: 0.875rem !important;
    }
    .select2-container--focus .select2-selection--single {
        border-color: #ef4444 !important; 
        ring: 2px solid #fecaca !important; 
    }
</style>

<div class="p-6 max-w-3xl mx-auto">
    
    {{-- Header Halaman --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Atlet Baru</h2>
        <p class="text-sm text-gray-500">Lengkapi formulir di bawah ini untuk mendaftarkan atlet renang baru.</p>
    </div>

    {{-- Form Container --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        
        
        <form action="{{ route('institution.athlete.store') }}" method="POST">
            @csrf

            <div class="p-8 space-y-6">

                {{-- Input: Nama Lengkap --}}
                <div class="space-y-2">
                    <label for="name" class="text-sm font-semibold text-gray-700">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input type="text" name="name" id="name"
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all placeholder-gray-400"
                               placeholder="Masukkan nama lengkap atlet" 
                               value="{{ old('name') }}" required>
                    </div>
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                {{-- Specialist/Gaya Utama --}}
                <div class="space-y-2">
                    <label for="specialist" class="text-sm font-semibold text-gray-700">Spesialisasi/Gaya Utama</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <i class="fas fa-swimmer text-gray-400"></i>
                        </div>
                        <select name="specialist" id="specialist" 
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all text-gray-600 bg-white appearance-none cursor-pointer">
                            <option value="">Pilih Gaya Utama (Opsional)</option>
                            <option value="Gaya Bebas" {{ old('specialist') == 'Gaya Bebas' ? 'selected' : '' }}>Gaya Bebas</option>
                            <option value="Gaya Punggung" {{ old('specialist') == 'Gaya Punggung' ? 'selected' : '' }}>Gaya Punggung</option>
                            <option value="Gaya Dada" {{ old('specialist') == 'Gaya Dada' ? 'selected' : '' }}>Gaya Dada</option>
                            <option value="Gaya Kupu-kupu" {{ old('specialist') == 'Gaya Kupu-kupu' ? 'selected' : '' }}>Gaya Kupu-kupu</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    @error('specialist')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input: Jenis Kelamin --}}
                <div class="space-y-2">
                    <label for="gender" class="text-sm font-semibold text-gray-700">Jenis Kelamin</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-10">
                            <i class="fas fa-venus-mars text-gray-400"></i>
                        </div>
                        <select name="gender" id="gender" 
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all text-gray-600 bg-white appearance-none cursor-pointer"
                                required>
                            <option value="" disabled selected>Pilih Jenis Kelamin</option>
                            <option value="Putra" {{ old('gender') == 'Putra' ? 'selected' : '' }}>Laki-laki (Putra)</option>
                            <option value="Putri" {{ old('gender') == 'Putri' ? 'selected' : '' }}>Perempuan (Putri)</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    @error('gender')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Grid untuk Tempat & Tanggal Lahir --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- AREA API: Tempat Lahir (Provinsi & Kota) --}}
                    <div class="space-y-4">
                        
                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-gray-700">Provinsi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-20">
                                    <i class="fas fa-map text-gray-400"></i>
                                </div>
                                <select id="select_provinsi" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all text-gray-600 bg-white appearance-none cursor-pointer">
                                    <option value="">Pilih Provinsi...</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Input Kota/Kabupaten (Ini yang dikirim ke DB) --}}
                        <div class="space-y-2">
                            <label for="place_of_birth" class="text-sm font-semibold text-gray-700">Kabupaten/Kota (Tempat Lahir)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none z-20">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                </div>
                                
                                <select name="place_of_birth" id="select_kota" class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all text-gray-600 bg-white appearance-none cursor-pointer" required>
                                    <option value="">Pilih Provinsi Terlebih Dahulu</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            
                            @error('place_of_birth')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Input: Tanggal Lahir --}}
                    <div class="space-y-2">
                        <label for="birth_date" class="text-sm font-semibold text-gray-700">Tanggal Lahir</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                            </div>
                            <input type="date" name="birth_date" id="birth_date" 
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none transition-all text-gray-600"
                                   value="{{ old('birth_date') }}" required>
                        </div>
                        @error('birth_date')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                        

            </div>

            {{-- Footer Tombol --}}
            <div class="px-8 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-3">
                
                <a href="{{ route('institution.athlete.index') }}" 
                   class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 rounded-xl text-sm font-medium text-white bg-red-600 hover:bg-red-700 shadow-md shadow-red-200 transition-all transform hover:-translate-y-0.5">
                    <i class="fas fa-save mr-2"></i> Simpan Data
                </button>
            </div>

        </form>
    </div>
</div>

{{-- SCRIPT UNTUK LOAD API WILAYAH --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // 1. Inisialisasi Select2
        $('#select_provinsi').select2({
            placeholder: "Cari Provinsi...",
            allowClear: true
        });
        $('#select_kota').select2({
            placeholder: "Pilih Provinsi Dulu",
            allowClear: true
        });

        // 2. Ambil Data Provinsi dari API Emsifa
        fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
            .then(response => response.json())
            .then(provinces => {
                let options = '<option value="">Pilih Provinsi...</option>';
                provinces.forEach(province => {
                    options += `<option value="${province.id}" data-id="${province.id}">${province.name}</option>`;
                });
                $('#select_provinsi').html(options).trigger('change');
            });

        // 3. Ketika Provinsi Dipilih -> Ambil Kota
        $('#select_provinsi').on('change', function() {
            let provinceId = $(this).val();
            let kotaSelect = $('#select_kota');

            // Reset
            kotaSelect.html('<option value="">Memuat Kota...</option>').prop('disabled', true);

            if (provinceId) {
                fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`)
                    .then(response => response.json())
                    .then(regencies => {
                        let options = '<option value="">Pilih Kabupaten/Kota...</option>';
                        regencies.forEach(regency => {
                            
                            options += `<option value="${regency.name}">${regency.name}</option>`;
                        });
                        kotaSelect.html(options).prop('disabled', false).trigger('change.select2');
                    })
                    .catch(err => {
                        console.error('Error loading cities:', err);
                        kotaSelect.html('<option value="">Error memuat kota</option>').prop('disabled', true);
                    });
            } else {
                kotaSelect.html('<option value="">Pilih Provinsi Dulu</option>').prop('disabled', true);
            }
        });
    });
</script>

@endsection