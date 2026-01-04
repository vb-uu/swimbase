@php
    // Default variable
    $role = 'guest';
    $displayName = 'User';
    $user = null;
    $guardName = 'web';
    $badgeText = 'Guest User';
    $badgeColor = 'bg-gray-500';
    $gradient = 'from-gray-50 to-white';

    // 1. CEK SUPER ADMIN
    if (auth()->guard('super_admin')->check()) {
        $user = auth()->guard('super_admin')->user();
        $role = 'super_admin';
        $displayName = $user->name ?? 'Super Administrator';
        $guardName = 'super_admin';
        
        // Style: Purple
        $badgeText = 'Kontrol Utama';
        $badgeColor = 'bg-purple-500';
        $gradient = 'from-purple-50 to-white';
        
    // 2. CEK ADMIN (EVENT ORGANIZER)
    } elseif (auth()->guard('admin')->check()) {
        $user = auth()->guard('admin')->user();
        $role = 'admin';
        $displayName = $user->name ?? 'Admin Lomba';
        $guardName = 'admin';
        
        // Style: Blue
        $badgeText = 'Penyelenggara Lomba';
        $badgeColor = 'bg-blue-500';
        $gradient = 'from-blue-50 to-white';

    // 3. CEK CLUB
    } elseif (auth()->guard('club')->check()) {
        $user = auth()->guard('club')->user();
        $role = 'club';
        $displayName = $user->name ?? 'Admin Klub'; 
        $guardName = 'club';
        
        // Style: Red
        $badgeText = 'Admin Klub';
        $badgeColor = 'bg-red-500';
        $gradient = 'from-red-50 to-white';

    // 4. CEK INSTITUTION (SEKOLAH/KAMPUS)
    // Pastikan di config/auth.php guard-nya bernama 'institution'
    } elseif (auth()->guard('institution')->check()) {
        $user = auth()->guard('institution')->user();
        $role = 'institution';
        $displayName = $user->name ?? 'Admin Institusi';
        $guardName = 'institution';
        
        // Style: Orange
        $badgeText = 'Admin Sekolah/Univ';
        $badgeColor = 'bg-orange-500'; 
        $gradient = 'from-orange-50 to-white';
    }
@endphp

<aside class="w-72 bg-white border-r border-gray-100 flex-shrink-0 flex flex-col transition-all duration-300 shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 h-screen sticky top-0">
    
    {{-- MENU NAVIGATION --}}
    <nav class="flex-1 overflow-y-auto px-3 pt-6 custom-scrollbar pb-6">

        {{-- ===============================================================
             1. MENU SUPER ADMIN
             =============================================================== --}}
        @if($role === 'super_admin')
            
            <div class="mb-2">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Dasbor</p>
                <a href="{{ route('super.dashboard') }}" class="nav-item {{ request()->routeIs('super.dashboard') ? 'active-purple' : '' }}">
                    <i class="fas fa-chart-line w-5 text-center"></i> Ringkasan
                </a>
            </div>

            <div class="my-4">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Manajemen Konten</p>
                <div class="space-y-1">
                    <a href="{{ route('gallery.index') }}" class="nav-item {{ request()->routeIs('gallery.*') ? 'active-purple' : '' }}">
                        <i class="fas fa-images w-5 text-center"></i> Manajemen Galeri
                    </a>

                    <a href="{{ route('super.users.index') }}" class="nav-item {{ request()->routeIs('super.users.*') ? 'active-purple' : '' }}">
                        <i class="fas fa-swimmer w-5 text-center"></i> Manajemen Atlet
                    </a>

                    <a href="{{ route('super.institutions.management.index') }}" class="nav-item {{ request()->routeIs('super.institutions.*') ? 'active-purple' : '' }}">
                        <i class="fas fa-school w-5 text-center"></i> Manajemen Institusi
                    </a>

                    <a href="{{ route('super.clubs.management.index') }}" class="nav-item {{ request()->routeIs('super.clubs.*') ? 'active-purple' : '' }}">
                        <i class="fas fa-users w-5 text-center"></i> Manajemen Klub
                    </a>

                    <a href="{{ route('super.admins.management.index') }}" class="nav-item {{ request()->routeIs('super.admins.*') ? 'active-purple' : '' }}">
                        <i class="fas fa-user-shield w-5 text-center"></i> Manajemen Admin 
                    </a>
                </div>
            </div>

        {{-- ===============================================================
             2. MENU ADMIN (OPERATOR LOMBA)
             =============================================================== --}}
        @elseif($role === 'admin')
            
            <div class="mb-2">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Utama</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active-blue' : '' }}">
                        <i class="fas fa-home w-5 text-center"></i> Dasbor
                    </a>

                    <a href="{{ route('admin.profile.show') }}" class="nav-item {{ request()->routeIs('admin.profile.*') ? 'active-blue' : '' }}">
                        <i class="fas fa-user-circle w-5 text-center"></i> Profil Saya
                    </a>
                </div>
            </div>

            <div class="my-4">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Manajemen Lomba</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.event.index') }}" class="nav-item {{ request()->routeIs('admin.event.*') ? 'active-blue' : '' }}">
                        <i class="fas fa-calendar-check w-5 text-center"></i> Manajemen Lomba
                    </a>

                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.achievements.*') ? 'active-blue' : '' }}">
                        <i class="fas fa-medal w-5 text-center"></i> Hasil & Rekor
                    </a>

                    <a href="{{ route('gallery.index') }}" class="nav-item {{ request()->routeIs('gallery.*') ? 'active-blue' : '' }}">
                        <i class="fas fa-images w-5 text-center"></i> Manajemen Galeri
                    </a>
                </div>
            </div>



        {{-- ===============================================================
             3. MENU CLUB & INSTITUTION (PARTICIPANTS)
             =============================================================== --}}
        @elseif($role === 'club' || $role === 'institution')
            
            {{-- Tentukan warna active berdasarkan role --}}
            @php $activeClass = ($role === 'club') ? 'active-red' : 'active-orange'; @endphp
            
            <div class="mb-2">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Utama</p>
                @php
                    if ($role === 'club') {
                        $dashboardHref = 'http://127.0.0.1:8000/club';
                    } elseif ($role === 'institution') {
                        $dashboardHref = 'http://127.0.0.1:8000/institution/dashboard';
                    } else {
                        $dashboardHref = route('home');
                    }
                @endphp
                <a href="{{ $dashboardHref }}" class="nav-item {{ request()->routeIs('dashboard') ? $activeClass : '' }}">
                    <i class="fas fa-th-large w-5 text-center"></i> Dasbor
                </a>
            </div>

            <div class="my-4">
                <p class="px-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Manajemen Tim</p>
                <div class="space-y-1">
                    {{-- Menu Athletes - Dynamic Route Based on Guard --}}
                    <a href="@auth('club'){{ route('club.athlete.index') }}@elseauth('institution'){{ route('institution.athlete.index') }}@endauth" 
                       class="nav-item {{ request()->routeIs('athlete.*') || request()->routeIs('club.athlete.*') || request()->routeIs('institution.athlete.*') ? $activeClass : '' }}">
                        <i class="fas fa-users w-5 text-center"></i> Atlet Saya
                    </a>
                    
                    {{-- Menu Events (Pendaftaran) --}}
                    <a href="{{ route('events.list') }}" class="nav-item {{ request()->routeIs('events.list') ? $activeClass : '' }}">
                        <i class="fas fa-calendar-alt w-5 text-center"></i> Ikuti Lomba
                    </a>

                    {{-- Histori Prestasi --}}
                    <a href="{{ route('achievements.index') }}" class="nav-item {{ request()->routeIs('achievements.index') ? $activeClass : '' }}">
                        <i class="fas fa-trophy w-5 text-center"></i> Prestasi
                    </a>
                </div>
            </div>

        @endif

        {{-- ===============================================================
             LOGOUT (HANYA JIKA LOGIN)
             =============================================================== --}}
        @if($role !== 'guest')
            <div class="mt-auto pt-4 border-t border-gray-200 px-3">
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <input type="hidden" name="guard" value="{{ $guardName }}">
                    
                    <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 rounded-lg transition-all group shadow-md hover:shadow-lg">
                        <i class="fas fa-sign-out-alt w-5 text-center group-hover:scale-110 transition-transform"></i> 
                        <span class="ml-3">Keluar</span>
                    </button>
                </form>
            </div>
        @endif

    </nav>
</aside>

{{-- 
    CSS STYLE (Letakkan di file app.css atau <style> head)
--}}
<style>
    /* Base Nav Item */
    .nav-item {
        @apply flex items-center px-4 py-2 text-sm rounded-lg transition-all font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900 cursor-pointer;
    }
    
    /* Club Active (Red) */
    .nav-item.active-red {
        @apply bg-red-50 text-red-700 font-semibold shadow-sm ring-1 ring-red-100;
    }
    .nav-item.active-red i { @apply text-red-600; }

    /* Institution Active (Orange) */
    .nav-item.active-orange {
        @apply bg-orange-50 text-orange-700 font-semibold shadow-sm ring-1 ring-orange-100;
    }
    .nav-item.active-orange i { @apply text-orange-600; }

    /* Super Admin Active (Purple) */
    .nav-item.active-purple {
        @apply bg-purple-50 text-purple-700 font-semibold shadow-sm ring-1 ring-purple-100;
    }
    .nav-item.active-purple i { @apply text-purple-600; }

    /* Admin Active (Blue) */
    .nav-item.active-blue {
        @apply bg-blue-50 text-blue-700 font-semibold shadow-sm ring-1 ring-blue-100;
    }
    .nav-item.active-blue i { @apply text-blue-600; }

    /* Custom Scrollbar for Sidebar */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 20px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #d1d5db; }
</style>