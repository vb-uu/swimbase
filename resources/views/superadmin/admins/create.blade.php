@extends('layouts.layout')

@section('title', 'Tambah Admin Baru')

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tambah Admin Baru</h1>
            <p class="text-sm text-slate-500 mt-1">Daftarkan admin baru ke dalam sistem.</p>
        </div>
        <a href="{{ route('super.admins.management.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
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

        <form action="{{ route('super.admins.management.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Nama Admin --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-user text-red-600 mr-1"></i> Nama Admin <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Contoh: Budi Santoso">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-envelope text-red-600 mr-1"></i> Email <span class="text-red-600">*</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="admin@example.com">
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-lock text-red-600 mr-1"></i> Password <span class="text-red-600">*</span>
                </label>
                <input type="password" name="password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Minimal 6 karakter">
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <i class="fas fa-check-circle text-red-600 mr-1"></i> Konfirmasi Password <span class="text-red-600">*</span>
                </label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-200" placeholder="Ulangi password">
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-100">
                <a href="{{ route('super.admins.management.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-colors flex items-center gap-2">
                    <i class="fas fa-save"></i> Simpan Admin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
