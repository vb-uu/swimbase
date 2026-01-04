@extends('layouts.layout')

@section('title', 'Daftar Atlet - Swim Base')

@section('content')
<style>
    body { padding-top: 80px; }
    
    .hero-section {
        background: url('{{ asset("images/dashboard-swim.png") }}') center/cover no-repeat;
        padding: 60px 20px;
        color: white;
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
    }

    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
        filter: blur(40px);
    }

    .hero-section h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        position: relative;
        z-index: 1;
    }

    .hero-section p {
        font-size: 1.1rem;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }

    .container-main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 60px;
    }

    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
        border: 1px solid #e5e5e5;
    }

    .filter-section input,
    .filter-section select {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.3s;
        color: #000000;
    }

    .filter-section input::placeholder {
        color: #666;
    }

    .filter-section option {
        color: #000000;
        background-color: white;
    }

    .filter-section input:focus,
    .filter-section select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.18);
        border-left: 5px solid #e63946;
        border: 1px solid #e5e5e5;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #000000;
    }

    .stat-label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        margin-top: 5px;
    }

    .stats-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .no-data {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .no-data i {
        font-size: 48px;
        color: #ddd;
        display: block;
        margin-bottom: 20px;
    }

    .gender-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .gender-male {
        background: #e3f2fd;
        color: #1976d2;
    }

    .gender-female {
        background: #fce4ec;
        color: #c2185b;
    }

    @media (max-width: 768px) {
        .hero-section h1 {
            font-size: 1.8rem;
        }

        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-section input,
        .filter-section select {
            width: 100%;
        }

        .athlete-card {
            flex-direction: column !important;
        }

        .athlete-card > div:first-child {
            flex: 0 0 auto !important;
            width: 100% !important;
        }

        .athletes-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

{{-- Hero Section --}}
<div class="hero-section">
    <h1>Daftar Atlet Renang</h1>
    <p>Jelajahi profil atlet-atlet terbaik dari berbagai klub renang</p>
</div>

<div class="container-main">
    {{-- Statistik --}}
    <div class="stats-section">
        <div class="stat-card">
            <div class="stat-number">{{ $total_athletes ?? 0 }}</div>
            <div class="stat-label">Total Atlet</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $total_clubs ?? 0 }}</div>
            <div class="stat-label">Klub Terdaftar</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $total_male ?? 0 }}</div>
            <div class="stat-label">Atlet Putra</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $total_female ?? 0 }}</div>
            <div class="stat-label">Atlet Putri</div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="filter-section">
        <form action="{{ route('atlet') }}" method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; width: 100%;">
            <input type="text" name="search" placeholder="Cari nama atlet..." value="{{ request('search') }}" style="flex: 1; min-width: 200px;">
            <select name="gender" style="min-width: 150px;">
                <option value="">Semua Gender</option>
                <option value="Putra" {{ request('gender') === 'Putra' ? 'selected' : '' }}>Putra</option>
                <option value="Putri" {{ request('gender') === 'Putri' ? 'selected' : '' }}>Putri</option>
            </select>
            <select name="club" style="min-width: 150px;">
                <option value="">Semua Klub</option>
                @foreach($clubs ?? [] as $club)
                    <option value="{{ $club->id }}" {{ request('club') == $club->id ? 'selected' : '' }}>
                        {{ $club->name }}
                    </option>
                @endforeach
            </select>

            <select name="institution" style="min-width: 150px;">
                <option value="">Semua Institusi</option>
                @foreach($institutions ?? [] as $institution)
                    <option value="{{ $institution->id }}" {{ request('institution') == $institution->id ? 'selected' : '' }}>
                        {{ $institution->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" style="padding: 10px 20px; background: #e63946; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                Cari
            </button>
            <a href="{{ route('atlet') }}" style="padding: 10px 20px; background: #f0f0f0; color: #333; text-decoration: none; border-radius: 8px; font-weight: 600; display: inline-flex; align-items: center;">
                Reset
            </a>
        </form>
    </div>

    {{-- Grid View (Card Layout - Persegi Panjang) --}}
    <div id="grid-view" class="view" style="display: block;">
        @if(isset($athletes) && $athletes->count() > 0)
            <div class="athletes-grid" style="display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(600px, 1fr));">
                @foreach($athletes as $athlete)
                    <div class="athlete-card" style="background: white; border: 1px solid #e9ecef; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 20px rgba(0,0,0,0.08); transition: 0.3s; display: flex; flex-direction: row;">
                        
                        {{-- Left Side: Avatar & Basic Info --}}
                        <div style="flex: 0 0 120px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; padding: 20px;">
                            <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: bold; border: 2px solid white;">
                                {{ strtoupper(substr($athlete->name, 0, 1)) }}
                            </div>
                            <div style="font-size: 12px; margin-top: 8px; opacity: 0.9; text-align: center;">
                                ID: {{ $athlete->id }}
                            </div>
                        </div>

                        {{-- Right Side: Details --}}
                        <div style="flex: 1; padding: 20px;">
                            <div style="display: grid; gap: 12px;">
                                
                                {{-- Row 1: Nama & Klub --}}
                                <div>
                                    <div style="font-size: 14px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Nama Atlet</div>
                                    <div style="font-size: 16px; font-weight: 700; color: #333;">{{ $athlete->name }}</div>
                                </div>

                                {{-- Row 2: Club Info --}}
                                <div>
                                    <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Klub</div>
                                    <div style="font-size: 14px; font-weight: 600; color: #555;">{{ $athlete->club->name ?? '-' }}</div>
                                </div>

                                <div>
                                    <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Institusi</div>
                                    <div style="font-size: 14px; font-weight: 600; color: #555;">
                                        @if($athlete->institutions && $athlete->institutions->count() > 0)
                                            {{ $athlete->institutions->first()->name }}
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>

                                {{-- Row 3: Birth Info & Gender --}}
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    
                                    <div>
                                        <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Kabupaten</div>
                                        <div style="font-size: 14px; color: #555;">{{ $athlete->club->city ?? '-' }}</div>
                                    </div>

                                    <div>
                                        <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Provinsi</div>
                                        <div style="font-size: 14px; color: #555;">{{ $athlete->club->province ?? '-' }}</div>
                                    </div>

                                    <div>
                                        <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Tanggal Lahir</div>
                                        <div style="font-size: 14px; color: #555;">
                                            {{ $athlete->birth_date ? \Carbon\Carbon::parse($athlete->birth_date)->translatedFormat('d M Y') : '-' }}
                                        </div>
                                    </div>
                                </div>

                                {{-- Row 4: Gender & Specialist --}}
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div>
                                        <span class="gender-badge {{ $athlete->gender === 'Putra' ? 'gender-male' : 'gender-female' }}" style="display: inline-block;">
                                            {{ $athlete->gender === 'Putra' ? '👦 Putra' : '👧 Putri' }}
                                        </span>
                                    </div>
                                    <div>
                                        <div style="font-size: 12px; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px;">Gaya Spesialis</div>
                                        <div style="font-size: 14px; font-weight: 600; color: #555;">
                                            @if($athlete->specialist)
                                                <span style="display: inline-block; background: #e3f2fd; color: #1976d2; padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                                                    {{ $athlete->specialist }}
                                                </span>
                                            @else
                                                <span style="color: #999;">-</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('athlete.event.show', ['id' => $athlete->id]) }}" style="padding: 10px 40px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s; display: inline-block;" onmouseover="this.style.background='#5568d3'" onmouseout="this.style.background='#667eea'">
                                        Event history
                                    </a>
                                </div>


                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-data">
                <i class="fas fa-user-slash"></i>
                <p style="font-size: 16px; margin-bottom: 10px;">Tidak ada atlet ditemukan</p>
                <small>Coba ubah filter pencarian Anda</small>
            </div>
        @endif
    </div>

    {{-- Pagination --}}
    @if(isset($athletes) && method_exists($athletes, 'hasPages') && $athletes->hasPages())
    <div style="display: flex; flex-direction: column; gap: 20px; margin-top: 40px;">
        <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.15); border: 1px solid #e5e5e5;">
            <div style="display: flex; flex-direction: column; gap: 20px; align-items: center;">
                <div style="font-size: 14px; color: #666;">
                    Menampilkan <span style="font-weight: bold;">{{ $athletes->firstItem() }}</span> hingga <span style="font-weight: bold;">{{ $athletes->lastItem() }}</span> dari <span style="font-weight: bold;">{{ $athletes->total() }}</span> atlet
                </div>
                
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; justify-content: center;">
                    {{--  Tombol sebelumnya --}}
                    @if($athletes->onFirstPage())
                        <button disabled style="padding: 8px 12px; background: #f0f0f0; color: #ccc; border: none; border-radius: 8px; cursor: not-allowed; font-weight: 600;">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    @else
                        <a href="{{ $athletes->previousPageUrl() }}" style="padding: 8px 12px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.background='#5568d3'" onmouseout="this.style.background='#667eea'">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif

                    {{-- nomor halaman --}}
                    @php
                        $pages = $athletes->getUrlRange(1, $athletes->lastPage());
                    @endphp
                    @foreach($pages as $page => $url)
                        @if($page == $athletes->currentPage())
                            <button disabled style="padding: 8px 12px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: default;">{{ $page }}</button>
                        @else
                            <a href="{{ $url }}" style="padding: 8px 12px; background: #e9ecef; color: #333; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s; display: inline-block;" onmouseover="this.style.background='#ddd'" onmouseout="this.style.background='#e9ecef'">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- tombol selanjutnya --}}
                    @if($athletes->hasMorePages())
                        <a href="{{ $athletes->nextPageUrl() }}" style="padding: 8px 12px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.background='#5568d3'" onmouseout="this.style.background='#667eea'">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <button disabled style="padding: 8px 12px; background: #f0f0f0; color: #ccc; border: none; border-radius: 8px; cursor: not-allowed; font-weight: 600;">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
