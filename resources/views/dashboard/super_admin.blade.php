@extends('layouts.layout')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="min-h-screen pt-20 pb-12" style="background: linear-gradient(135deg, rgba(100, 100, 100, 0.7), rgba(0, 0, 0, 0.7)), url('{{ asset('images/dashboard-swim.png') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="max-w-7xl mx-auto px-6">
        
        {{-- Welcome Section --}}
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-white mb-2">
                 Dashboard Super Admin
            </h1>
            <p class="text-gray-400">Selamat datang kembali, <span class="text-white font-semibold">{{ auth()->guard('super_admin')->user()->name ?? 'Super Admin' }}</span></p>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {{-- Total Admins --}}
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Admin</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ \App\Models\Admin::count() }}</p>
                    </div>
                    <div class="bg-blue-400/30 rounded-full p-4">
                        <i class="fas fa-user-tie text-2xl text-blue-200"></i>
                    </div>
                </div>
            </div>

            {{-- Total Clubs --}}
            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-lg p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm font-medium">Total Klub</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ \App\Models\Club::count() }}</p>
                    </div>
                    <div class="bg-red-400/30 rounded-full p-4">
                        <i class="fas fa-swimmer text-2xl text-red-200"></i>
                    </div>
                </div>
            </div>

            {{-- Total Institutions --}}
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Total Institusi</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ \App\Models\Institution::count() }}</p>
                    </div>
                    <div class="bg-orange-400/30 rounded-full p-4">
                        <i class="fas fa-school text-2xl text-orange-200"></i>
                    </div>
                </div>
            </div>

            {{-- Total Gallery --}}
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Total Galeri</p>
                        <p class="text-3xl font-bold text-white mt-2">{{ \App\Models\Gallery::count() }}</p>
                    </div>
                    <div class="bg-purple-400/30 rounded-full p-4">
                        <i class="fas fa-images text-2xl text-purple-200"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            
            {{-- Quick Actions --}}
            <div class="bg-slate-800 rounded-lg p-6 shadow-lg border border-slate-700">
                <h2 class="text-xl font-bold text-white mb-4">
                     Kelola
                </h2>
                <div class="space-y-3">
                    <a href="{{ route('gallery.create') }}" class="block bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg font-semibold transition-all text-center">
                        <i class="fas fa-plus"></i> Tambah Galeri
                    </a>
                    <a href="{{ route('gallery.index') }}" class="block bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-semibold transition-all text-center">
                        <i class="fas fa-images"></i> Kelola Galeri
                    </a>
                    <a href="{{ route('super.users.index') }}" class="block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-3 rounded-lg font-semibold transition-all text-center">
                        <i class="fas fa-users"></i> Kelola User
                    </a>
                </div>
            </div>

            {{-- Recent Activities --}}
            <div class="bg-slate-800 rounded-lg p-6 shadow-lg border border-slate-700">
                <h2 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-history text-blue-400"></i> Aktivitas Terbaru
                </h2>
                <div class="space-y-3">
                    @php
                        $activities = \App\Models\ActivityLog::orderBy('created_at', 'desc')->limit(5)->get();
                    @endphp
                    @if($activities->count() > 0)
                        @foreach($activities as $activity)
                            <div class="text-sm border-l-2 border-purple-500 pl-3 py-2">
                                <p class="text-gray-300 font-medium">{{ $activity->action ?? 'Activity' }}</p>
                                <p class="text-gray-500 text-xs">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    @else
                        <p class="text-gray-400 text-center py-4">Belum ada aktivitas</p>
                    @endif
                </div>
            </div>

            {{-- System Status --}}
            <div class="bg-slate-800 rounded-lg p-6 shadow-lg border border-slate-700">
                <h2 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-server text-green-400"></i> Status Sistem
                </h2>
                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-300 text-sm font-medium">Database</span>
                            <span class="bg-emerald-500 text-white text-xs px-2 py-1 rounded">Online</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-300 text-sm font-medium">Server</span>
                            <span class="bg-emerald-500 text-white text-xs px-2 py-1 rounded">Running</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-2">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Data Tables Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            {{-- Recent Admins --}}
            <div class="bg-slate-800 rounded-lg p-6 shadow-lg border border-slate-700 overflow-hidden">
                <h2 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-user-tie text-blue-400"></i> Admin Terbaru
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-700">
                                <th class="text-left text-gray-400 py-3 px-2">Nama</th>
                                <th class="text-left text-gray-400 py-3 px-2">Email</th>
                                <th class="text-left text-gray-400 py-3 px-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $admins = \App\Models\Admin::latest()->limit(5)->get();
                            @endphp
                            @forelse($admins as $admin)
                                <tr class="border-b border-slate-700 hover:bg-slate-700/50 transition-colors">
                                    <td class="text-gray-300 py-3 px-2 font-medium">{{ $admin->name }}</td>
                                    <td class="text-gray-400 py-3 px-2 text-xs">{{ $admin->email }}</td>
                                    <td class="py-3 px-2">
                                        <span class="bg-emerald-500/20 text-emerald-300 px-2 py-1 rounded text-xs font-semibold">Aktif</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-gray-400 text-center py-4">Belum ada admin</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Galleries --}}
            <div class="bg-slate-800 rounded-lg p-6 shadow-lg border border-slate-700 overflow-hidden">
                <h2 class="text-xl font-bold text-white mb-4">
                    <i class="fas fa-images text-purple-400"></i> Galeri Terbaru
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-700">
                                <th class="text-left text-gray-400 py-3 px-2">Judul</th>
                                <th class="text-left text-gray-400 py-3 px-2">Dibuat</th>
                                <th class="text-left text-gray-400 py-3 px-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $galleries = \App\Models\Gallery::latest()->limit(5)->get();
                            @endphp
                            @forelse($galleries as $gallery)
                                <tr class="border-b border-slate-700 hover:bg-slate-700/50 transition-colors">
                                    <td class="text-gray-300 py-3 px-2 font-medium truncate">{{ $gallery->judul }}</td>
                                    <td class="text-gray-400 py-3 px-2 text-xs">{{ $gallery->created_at->format('d/m/Y') }}</td>
                                    <td class="py-3 px-2">
                                        <a href="{{ route('gallery.edit', $gallery->id) }}" class="text-blue-400 hover:text-blue-300">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-gray-400 text-center py-4">Belum ada galeri</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Footer Info --}}
        <div class="mt-8 text-center text-gray-500 text-sm">
            <p>Swim Base ID - Super Admin Dashboard © {{ date('Y') }}</p>
        </div>
    </div>
</div>

<style>
    /* Smooth transitions and animations */
    .hover\:shadow-xl:hover {
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
    }

    /* Gradient background animation */
    @keyframes gradient-shift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>
@endsection
