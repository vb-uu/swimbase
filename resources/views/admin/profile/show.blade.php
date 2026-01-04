@extends('layouts.layout')

@section('title', 'Profil Admin - ' . $admin->name)

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Profil Admin</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $admin->name }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-bold text-sm transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Profile Card --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                    @if($admin->profile_photo_path)
                        <img src="{{ asset('storage/' . $admin->profile_photo_path) }}" alt="Profile Photo" class="w-20 h-20 rounded-full object-cover border-4 border-blue-200 shadow-md">
                    @else
                        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white text-4xl font-bold">
                            {{ substr($admin->name, 0, 1) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">{{ $admin->name }}</h2>
                        <p class="text-slate-500">Admin Event Organizer</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm text-slate-600">Email</p>
                            <p class="font-bold text-slate-800">{{ $admin->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm text-slate-600">Status</p>
                            <p class="font-bold text-slate-800">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">Aktif</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-sm text-slate-600">Bergabung Sejak</p>
                            <p class="font-bold text-slate-800">{{ $admin->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-100 flex gap-3">
                    <a href="{{ route('admin.profile.edit') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-bold text-sm transition-colors flex items-center gap-2">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Info Card --}}
        <div>
            <div class="bg-blue-50 rounded-3xl border border-blue-100 shadow-sm p-6">
                <h3 class="font-bold text-blue-900 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle"></i> Informasi
                </h3>
                <div class="space-y-3 text-sm text-blue-800">
                    <p>• Profil Anda bersifat pribadi</p>
                    <p>• Gunakan email yang valid</p>
                    <p>• Password minimal 6 karakter</p>
                    <p>• Pastikan password aman</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
