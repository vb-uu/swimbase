<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Swim Base')</title>

    {{-- Font & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#D92323',
                        dark: '#0f172a',
                        darker: '#020617',
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #ffffff; color: #333333; overflow-x: hidden; }

        /* NAVBAR GLASSMORPHISM */
        nav {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        nav .text-xl {
            color: white !important;
        }

        nav a {
            color: white !important;
        }

        nav button {
            color: white !important;
        }

        nav .text-gray-300 {
            color: #d1d5db !important;
        }

        nav .text-gray-300:hover {
            color: white !important;
        }

        /* PERBAIKAN DROPDOWN AGAR TIDAK HILANG */
        .dropdown-container {
            position: relative;
            padding-bottom: 20px; /* Jembatan agar kursor tidak lepas */
            margin-bottom: -20px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            width: 230px;
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            z-index: 1000;
            overflow: hidden;
            margin-top: -10px; /* Menempel ke tombol */
        }

        .dropdown-container:hover .dropdown-menu {
            display: block;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .nav-link { position: relative; }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 2px;
            background: #D92323; bottom: -4px; left: 0; transition: 0.3s;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        #mobile-menu { transition: max-height 0.3s ease-in-out; max-height: 0; overflow: hidden; }
        #mobile-menu.open { max-height: 500px; }

        /* Sidebar Overlay dari Kanan */
        #mobile-sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 35;
            display: none;
            backdrop-filter: blur(2px);
        }

        #mobile-sidebar-overlay.active {
            display: block;
        }

        #mobile-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 280px;
            height: 100vh;
            background: #1e293b;
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
            z-index: 40;
            overflow-y: auto;
            box-shadow: -4px 0 24px rgba(0,0,0,0.5);
        }

        #mobile-sidebar.open {
            transform: translateX(0);
        }

        /* Style aside dari sidebar.blade.php untuk mobile */
        #mobile-sidebar aside {
            width: 100% !important;
            height: 100% !important;
            position: static !important;
            border-right: none !important;
            background: #1e293b !important;
            padding: 0 !important;
            box-shadow: none !important;
            padding-top: 20px !important;
        }

        #mobile-sidebar aside .profile-section {
            padding: 20px !important;
            background: #0f172a !important;
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
            margin-bottom: 0 !important;
        }

        #mobile-sidebar aside .nav-items {
            padding: 0 !important;
        }

        #mobile-sidebar aside .nav-item {
            margin: 0 !important;
        }

        #mobile-sidebar aside a,
        #mobile-sidebar aside button {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            width: 100% !important;
            padding: 12px 16px !important;
            text-align: left !important;
            border: none !important;
            background: transparent !important;
            color: #e2e8f0 !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            border-radius: 0 !important;
            margin: 0 !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            text-decoration: none !important;
        }

        #mobile-sidebar aside a:hover,
        #mobile-sidebar aside button:hover {
            background: rgba(217, 35, 35, 0.15) !important;
            color: #D92323 !important;
        }

        #mobile-sidebar aside i {
            width: 20px !important;
            text-align: center !important;
        }

        #mobile-sidebar aside .divider {
            height: 1px !important;
            background: rgba(255,255,255,0.1) !important;
            margin: 12px 0 !important;
        }
    </style>
</head>

<body class="bg-white text-gray-900 font-sans antialiased">

    {{-- NAVBAR --}}
    <nav class="fixed w-full z-50 top-0 left-0 px-6 py-4">
        <div class="flex justify-between items-center">
            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo.png') }}" alt="SwimBase" class="h-10 w-auto">
                <div class="text-xl font-bold tracking-wide">
                    SWIM BASE <span class="text-primary">ID</span>
                </div>
            </a>

            {{-- MENU DESKTOP --}}
            <ul class="hidden md:flex items-center gap-8">
                <li><a href="{{ url('/') }}" class="nav-link text-gray-300 hover:text-white font-medium {{ Request::is('/') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('events.list') }}" class="nav-link text-gray-300 hover:text-white font-medium {{ request()->routeIs('events*') ? 'active' : '' }}">Event</a></li>
                <li><a href="{{ route('atlet') }}" class="nav-link text-gray-300 hover:text-white font-medium {{ request()->routeIs('atlet') ? 'active' : '' }}">Atlet</a></li>
                <li><a href="{{ route('galleryindex') }}" class="nav-link text-gray-300 hover:text-white font-medium {{ request()->routeIs('galleryindex') ? 'active' : '' }}">Galeri</a></li>
            </ul>

            {{-- WRAPPER KANAN: LOGIN/DASHBOARD + HAMBURGER --}}
            <div class="flex items-center gap-6">
                {{-- LOGIN / DASHBOARD (Hidden di mobile) --}}
                <div class="hidden md:block">
                    @php
                        // Cek guard mana yang login
                        $superAdminCheck = auth()->guard('super_admin')->check();
                        $adminCheck = auth()->guard('admin')->check();
                        $clubCheck = auth()->guard('club')->check();
                        $institutionCheck = auth()->guard('institution')->check();
                        $isLoggedIn = $superAdminCheck || $adminCheck || $clubCheck || $institutionCheck;
                    @endphp

                    @if($isLoggedIn)
                        {{-- TAMPILAN DASHBOARD (JIKA LOGIN) --}}
                        <div class="flex items-center gap-4">
                            @if($superAdminCheck)
                                <a href="{{ route('super.dashboard') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-full font-semibold transition-all flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Super Admin
                                </a>
                            @elseif($adminCheck)
                                <a href="{{ route('admin.dashboard') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-full font-semibold transition-all flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Admin
                                </a>
                            @elseif($clubCheck)
                                <a href="{{ route('club.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-full font-semibold transition-all flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Klub
                                </a>
                            @elseif($institutionCheck)
                                <a href="{{ route('institution.dashboard') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-full font-semibold transition-all flex items-center gap-2">
                                    <i class="fas fa-user-circle"></i> Institusi
                                </a>
                            @endif
                            
                            {{-- Logout Button --}}
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-full font-semibold transition-all">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    @else
                        {{-- TAMPILAN MASUK (JIKA GUEST) --}}
                        <div class="dropdown-container">
                            <button class="bg-primary hover:bg-red-700 text-white px-6 py-2 rounded-full font-semibold transition-all flex items-center gap-2">
                                Masuk <i class="fas fa-chevron-down text-xs"></i>
                            </button>

                            <div class="dropdown-menu">
                                <div class="px-4 py-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-white/5">
                                    Pilih Portal Akses
                                </div>
                                <a href="{{ route('institution.login') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-primary hover:text-white transition-colors">
                                    <i class="fas fa-school w-5 text-center"></i> Sekolah / Univ
                                </a>
                                <a href="{{ route('club.login') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-primary hover:text-white transition-colors">
                                    <i class="fas fa-swimmer w-5 text-center"></i> Klub Renang
                                </a>
                                <a href="{{ route('admin.login') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-primary hover:text-white transition-colors">
                                    <i class="fas fa-user-tie w-5 text-center"></i> Admin Event
                                </a>
                                <a href="{{ route('superadmin.login') }}" class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 hover:bg-primary hover:text-white transition-colors">
                                    <i class="fas fa-shield-alt w-5 text-center"></i> Super Admin
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- HAMBURGER BUTTON (Paling Kanan) --}}
                <button onclick="toggleSidebar()" class="text-white hover:text-primary transition-colors text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    {{-- SIDEBAR OVERLAY & SIDEBAR --}}
    <div id="mobile-sidebar-overlay" onclick="closeSidebar()"></div>
    
    {{-- SIDEBAR: Mobile Toggle + Desktop Fixed --}}
    <div id="mobile-sidebar">
        @include('layouts.sidebar.sidebar')
    </div>

    {{-- MOBILE MENU --}}
    <div id="mobile-menu" class="md:hidden fixed w-full bg-slate-900 border-b border-slate-800 z-40 top-[73px]">
        <ul class="flex flex-col p-4 space-y-2">
            <li><a href="{{ url('/') }}" class="block px-4 py-2 text-gray-300">Beranda</a></li>
            <li><a href="{{ route('events.list') }}" class="block px-4 py-2 text-gray-300">Event</a></li>
            <li><a href="{{ route('atlet') }}" class="block px-4 py-2 text-gray-300">Atlet</a></li>
            <li><a href="{{ route('galleryindex') }}" class="block px-4 py-2 text-gray-300">Galeri</a></li>
            <li><a href="{{ route('login') }}" class="block px-4 py-2 mt-2 bg-primary text-center rounded text-white font-bold">Masuk</a></li>
        </ul>
    </div>

    {{-- MAIN CONTENT --}}
    <main class="min-h-screen pt-20">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-100 border-t border-gray-300 py-10 mt-20">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <img src="{{ asset('images/logo.png') }}" class="h-12 mx-auto mb-4 opacity-75">
            <p class="text-gray-600 mb-6 font-light">Swim Base Indonesia — Digital Swimming Management.</p>
            <div class="text-gray-500 text-sm">&copy; {{ date('Y') }} Swim Base ID.</div>
        </div>
    </footer>

    {{-- White hamburger menu --}}
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('open');
            menu.style.maxHeight = menu.classList.contains('open') ? menu.scrollHeight + "px" : "0";
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('mobile-sidebar-overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('mobile-sidebar-overlay');
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        }
    </script>
    
    @stack('scripts')
</body>
</html>