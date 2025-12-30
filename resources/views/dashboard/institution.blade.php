@extends('layouts.layout')

@section('title', 'Institution Profile')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-300">
            {{-- Header Section --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 mb-12 pb-8 border-b border-gray-100">
                <div class="flex items-center gap-6">
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center text-white text-3xl font-bold shadow-lg">
                        {{ strtoupper(substr($institution->name ?? 'I', 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">{{ $institution->name ?? 'Institution Name' }}</h1>
                        <p class="text-gray-500 mt-1">{{ $institution->email ?? 'institution@example.com' }}</p>
                    </div>
                </div>
                <button class="w-full sm:w-auto px-6 py-2.5 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors font-medium shadow-lg border border-gray-800">
                    Edit Profile
                </button>
            </div>

            {{-- Form Fields --}}

                
                <div class="space-y-6">
                    {{-- Row 1: Institution Name and Type --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Institution Name
                            </label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $institution->name ?? '') }}"
                                placeholder="Enter institution name"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            />
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Type
                            </label>
                            <input
                                type="text"
                                name="type"
                                value="{{ old('type', $institution->type ?? '') }}"
                                placeholder="Enter institution type"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            />
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 2: Phone and Email --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Phone
                            </label>
                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone', $institution->phone ?? '') }}"
                                placeholder="Enter phone number"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            />
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-900 mb-2">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $institution->email ?? '') }}"
                                placeholder="Enter email address"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required
                            />
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 3: Address --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-900 mb-2">
                            Address
                        </label>
                        <textarea
                            name="address"
                            rows="3"
                            placeholder="Enter full institution address"
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                            required
                        >{{ old('address', $institution->address ?? '') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit Button --}}
                    <div class="flex justify-end pt-4">
                        <button type="submit" class="px-8 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors font-medium shadow-lg border border-gray-800">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>

            {{-- Email Section --}}
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Institution Email</h2>
                
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border-2 border-gray-300 shadow-lg">
                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md border border-gray-800">
                        <i class="fas fa-envelope text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-900 font-medium">{{ $institution->email ?? 'institution@example.com' }}</p>
                        <p class="text-gray-400 text-sm mt-0.5">Official email address</p>
                    </div>
                </div>

            </div>

            {{-- Athlete Management Section --}}
            <div class="mt-12 pt-8 border-t border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-semibold text-gray-900">Manajemen Atlet</h2>
                    <a href="{{ route('institution.athlete.index') }}" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors font-medium shadow-md">
                        Lihat Daftar Atlet
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('institution.athlete.create') }}" class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border-2 border-blue-300 hover:shadow-lg transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center text-white text-xl">
                                +
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Tambah Atlet Baru</p>
                                <p class="text-gray-600 text-sm">Daftarkan atlet baru ke institusi</p>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('institution.athlete.index') }}" class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl border-2 border-purple-300 hover:shadow-lg transition-all">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center text-white text-xl">
                                📋
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Daftar Atlet</p>
                                <p class="text-gray-600 text-sm">Lihat dan kelola semua atlet</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection