@extends('layouts.layout')

@section('title', 'Galeri')

@section('content')

    <style>
        .galeri-container {
            width: 100%;
            margin: 0 auto;
            background: #f8f8f8;
            padding-bottom: 40px;
        }

        .galeri-header img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-bottom: 3px solid #ccc;
        }

        .galeri-header-content {
            position: relative;
            width: 100%;
            height: 350px;
            overflow: hidden;
        }

        .galeri-header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .galeri-header-text {
            text-align: center;
            color: white;
        }

        .galeri-header-text h1 {
            font-size: 64px;
            font-weight: 700;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
            margin: 0;
            letter-spacing: 3px;
        }

        .galeri-header-text p {
            font-size: 18px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
            margin: 12px 0 0 0;
            color: #ddd;
        }

        .galeri-grid {
            margin: 30px auto;
            width: 85%;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .galeri-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.2);
            transition: .3s;
            background: white;
        }

        .galeri-item:hover {
            transform: scale(1.03);
        }

        .galeri-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .galeri-info {
            padding: 12px;
            background: white;
            min-height: 80px;
            display: flex;
            flex-direction: column;
        }

        .galeri-judul {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .galeri-desc {
            font-size: 12px;
            color: #666;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .galeri-keterangan {
            font-size: 11px;
            color: #666;
            margin-top: auto;
            font-style: italic;
        }

        footer {
            width: 100%;
            text-align: center;
            padding: 20px 0;
            font-size: 13px;
            color: #333;
            background: #f8f8f8;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ddd;
        }
    </style>

    <div class="galeri-container">

        {{-- GAMBAR BESAR --}}
        <div class="galeri-header">
            <div class="galeri-header-content">
                <img src="{{ asset('images/swim-atlet.png') }}" alt="Galeri Swim" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                <div class="galeri-header-overlay">
                    <div class="galeri-header-text">
                        <h1>GALERI</h1>
                        <p>Dokumentasi momen terbaik Swim Base Indonesia</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID GALERI --}}
        @if($galleries->count() > 0)
            <div class="galeri-grid">
                @foreach($galleries as $gallery)
                    <div class="galeri-item">
                        <img src="{{ asset($gallery->gambar) }}" alt="{{ $gallery->judul }}">
                        <div class="galeri-info">
                            <div class="galeri-judul">{{ $gallery->judul }}</div>
                            @if($gallery->deskripsi)
                                <div class="galeri-desc">{{ $gallery->deskripsi }}</div>
                            @endif
                            @if($gallery->keterangan)
                                <div class="galeri-keterangan">{{ $gallery->keterangan }}</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-image"></i>
                <p style="font-size: 16px; color: #666;">Belum ada galeri tersedia</p>
            </div>
        @endif

    </div>

    <footer>
        Copyrights © 2025 Swim Base. All Rights Reserved
    </footer>

@endsection