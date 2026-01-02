@extends('layouts.layout')

@section('title', 'Tambah Institusi Baru')

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Institusi Baru</h1>
            <p class="text-sm text-slate-500 mt-1">Daftarkan institusi pendidikan baru ke dalam sistem.</p>
        </div>
        <a href="{{ route('super.institutions.management.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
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

        <form action="{{ route('super.institutions.management.store_institusion') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Nama Institusi --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-building text-red-600 mr-1"></i> Nama Institusi <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Contoh: SMA Negeri 1 Bandung">
            </div>

            {{-- Tipe Institusi --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-graduation-cap text-red-600 mr-1"></i> Tipe Institusi <span class="text-red-600">*</span>
                </label>
                <select name="type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    <option value="">-- Pilih Tipe Institusi --</option>
                    <option value="school" {{ old('type') === 'school' ? 'selected' : '' }}>Sekolah (SMA/SMK)</option>
                    <option value="university" {{ old('type') === 'university' ? 'selected' : '' }}>Universitas</option>
                </select>
            </div>

            {{-- Lokasi (3 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Provinsi --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-map-pin text-red-600 mr-1"></i> Provinsi <span class="text-red-600">*</span>
                    </label>
                    <select id="province-select" name="province" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                        <option value="">Pilih Provinsi</option>
                    </select>
                    <span class="text-xs text-gray-500">Pilih provinsi institusi berada.</span>
                </div>

                {{-- Kota/Kabupaten --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-city text-red-600 mr-1"></i> Kota/Kabupaten <span class="text-red-600">*</span>
                    </label>
                    <select id="city-select" name="city" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                    <span class="text-xs text-gray-500">Pilih kota/kabupaten sesuai provinsi.</span>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-envelope text-red-600 mr-1"></i> Email <span class="text-red-600">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="institusi@example.com">
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-map text-red-600 mr-1"></i> Alamat Lengkap <span class="text-red-600">*</span>
                </label>
                <textarea name="address" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Jl. Pendidikan No. 123, Bandung">{{ old('address') }}</textarea>
            </div>

            {{-- Phone & Password (2 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Phone --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-phone text-red-600 mr-1"></i> Nomor Telepon <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="082123456789">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-lock text-red-600 mr-1"></i> Password <span class="text-red-600">*</span>
                    </label>
                    <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Minimal 6 karakter">
                </div>
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-check-circle text-red-600 mr-1"></i> Konfirmasi Password <span class="text-red-600">*</span>
                </label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Ulangi password">
            </div>

            {{-- Logo & Banner (2 Kolom) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Logo --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-image text-red-600 mr-1"></i> Logo Institusi
                    </label>
                    <input type="file" name="logo" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG | Ukuran max: 2MB</p>
                </div>

                {{-- Banner --}}
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        <i class="fas fa-rectangle-landscape text-red-600 mr-1"></i> Banner Institusi
                    </label>
                    <input type="file" name="banner" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200">
                    <p class="text-xs text-gray-500 mt-1">Format: JPEG, PNG, JPG | Ukuran max: 5MB</p>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <a href="{{ route('super.institutions.management.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Institusi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection {{-- <--- JANGAN LUPA INI! --}}

@section('scripts')
<script>
// Fetch provinsi
fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')
    .then(res => res.json())
    .then(data => {
        const select = document.getElementById('province-select');
        data.forEach(prov => {
            const opt = document.createElement('option');
            opt.value = prov.name;
            opt.textContent = prov.name;
            opt.dataset.id = prov.id;
            if ("{{ old('province') }}" === prov.name) opt.selected = true;
            select.appendChild(opt);
        });
    });

// Fetch kabupaten/kota saat provinsi dipilih
document.getElementById('province-select').addEventListener('change', function() {
    const provName = this.value;
    const provOpt = this.options[this.selectedIndex];
    const provId = provOpt.dataset.id;
    const citySelect = document.getElementById('city-select');
    citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
    if (!provId) return;
    fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provId}.json`)
        .then(res => res.json())
        .then(data => {
            data.forEach(city => {
                const opt = document.createElement('option');
                opt.value = city.name;
                opt.textContent = city.name;
                if ("{{ old('city') }}" === city.name) opt.selected = true;
                citySelect.appendChild(opt);
            });
        });
});

// Jika ada old('province'), trigger fetch kota/kabupaten saat halaman load
window.addEventListener('DOMContentLoaded', function() {
    const provSelect = document.getElementById('province-select');
    if (provSelect.value) {
        const event = new Event('change');
        provSelect.dispatchEvent(event);
    }
});
</script>
@endsection