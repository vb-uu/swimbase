@extends('layouts.layout')

@section('title', isset($gallery) ? 'Edit Galeri' : 'Tambah Galeri')

@section('content')
<div class="min-h-screen pt-24 pb-12" style="background: linear-gradient(135deg, rgba(100, 100, 100, 0.7), rgba(0, 0, 0, 0.7)), url('/images/dashboard-swim.png'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="max-w-3xl mx-auto px-6">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                {{ isset($gallery) ? 'Edit Galeri' : 'Tambah Galeri Baru' }}
            </h1>
            <p class="text-gray-400">Isi formulir di bawah untuk {{ isset($gallery) ? 'memperbarui' : 'membuat' }} galeri</p>
        </div>

        {{-- Alert Messages --}}
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ isset($gallery) ? route('gallery.update', $gallery->id) : route('gallery.store') }}" method="POST" enctype="multipart/form-data" class="bg-slate-800 rounded-lg p-8 shadow-lg">
            @csrf
            @if (isset($gallery))
                @method('PUT')
            @endif

            {{-- Judul --}}
            <div class="mb-6">
                <label for="judul" class="block text-white font-semibold mb-2">
                    <i class="fas fa-heading"></i> Judul Galeri
                </label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $gallery->judul ?? '') }}" 
                    class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 focus:border-primary focus:outline-none transition-all" 
                    placeholder="Masukkan judul galeri" required>
                @error('judul')
                    <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="mb-6">
                <label for="deskripsi" class="block text-white font-semibold mb-2">
                    <i class="fas fa-align-left"></i> Deskripsi
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                    class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 focus:border-primary focus:outline-none transition-all"
                    placeholder="Deskripsikan konten galeri ini (opsional)">{{ old('deskripsi', $gallery->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                    <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Keterangan --}}
            <div class="mb-6">
                <label for="keterangan" class="block text-white font-semibold mb-2">
                    <i class="fas fa-info-circle"></i> Keterangan
                </label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $gallery->keterangan ?? '') }}"
                    class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 focus:border-primary focus:outline-none transition-all"
                    placeholder="Keterangan singkat (opsional)">
                @error('keterangan')
                    <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Gambar --}}
            <div class="mb-6">
                <label for="gambar" class="block text-white font-semibold mb-2">
                    <i class="fas fa-image"></i> Gambar
                </label>
                
                {{-- Preview Gambar Lama --}}
                @if (isset($gallery) && $gallery->gambar)
                    <div class="mb-4">
                        <p class="text-gray-400 text-sm mb-2">Gambar Saat Ini:</p>
                        <img src="{{ asset($gallery->gambar) }}" alt="{{ $gallery->judul }}" class="max-w-xs h-40 object-cover rounded-lg border border-slate-600">
                    </div>
                @endif

                <div id="imagePreview" class="mb-4 hidden">
                    <p class="text-gray-400 text-sm mb-2">Preview:</p>
                    <img id="previewImg" src="" alt="Preview" class="max-w-xs h-40 object-cover rounded-lg border border-slate-600">
                </div>

                <input type="file" id="gambar" name="gambar" accept="image/*"
                    class="w-full bg-slate-700 text-white px-4 py-3 rounded-lg border border-slate-600 focus:border-primary focus:outline-none transition-all file:bg-primary file:text-white file:border-0 file:px-4 file:py-2 file:rounded file:cursor-pointer file:font-semibold"
                    {{ isset($gallery) ? '' : 'required' }}>
                <p class="text-gray-400 text-sm mt-2">
                    <i class="fas fa-info-circle"></i> Format: JPG, PNG, GIF | Ukuran maks: 5MB
                </p>
                @error('gambar')
                    <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex gap-4 pt-6 border-t border-slate-700">
                <a href="{{ route('gallery.index') }}" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 px-6 rounded-lg font-semibold transition-all text-center">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="flex-1 bg-primary hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    {{ isset($gallery) ? 'Perbarui Galeri' : 'Simpan Galeri' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Image Preview
    document.getElementById('gambar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImg').src = event.target.result;
                document.getElementById('imagePreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
