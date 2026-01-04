@extends('layouts.layout')

@section('title', 'Galeri')

@section('content')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .galeri-container {
            width: 100%;
            margin: 0 auto;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding-bottom: 60px;
            position: relative;
        }

        .galeri-container::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(52, 152, 219, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(155, 89, 182, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .galeri-container > * {
            position: relative;
            z-index: 1;
        }

        .galeri-header img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            display: block;
        }

        .galeri-header-content {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .galeri-header-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.5), rgba(155, 89, 182, 0.5));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 10;
            backdrop-filter: blur(2px);
        }

        .galeri-header-text {
            text-align: center;
            color: white;
            animation: slideDown 0.8s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .galeri-header-text h1 {
            font-size: 72px;
            font-weight: 800;
            text-shadow: 3px 3px 20px rgba(0, 0, 0, 0.4);
            margin: 0;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .galeri-header-text p {
            font-size: 20px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            margin: 16px 0 0 0;
            color: #f0f0f0;
            font-weight: 300;
            letter-spacing: 1px;
        }

        .galeri-section {
            max-width: 1200px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .galeri-section-title {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .galeri-section-title h2 {
            font-size: 36px;
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .galeri-section-title p {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: 300;
        }

        .galeri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 32px;
            width: 100%;
        }

        .galeri-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            background: white;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .galeri-item:nth-child(1) { animation-delay: 0.1s; }
        .galeri-item:nth-child(2) { animation-delay: 0.2s; }
        .galeri-item:nth-child(3) { animation-delay: 0.3s; }
        .galeri-item:nth-child(4) { animation-delay: 0.4s; }
        .galeri-item:nth-child(5) { animation-delay: 0.5s; }
        .galeri-item:nth-child(6) { animation-delay: 0.6s; }

        .galeri-item:hover {
            transform: translateY(-12px);
            box-shadow: 0 16px 48px rgba(52, 152, 219, 0.2);
        }

        .galeri-item:hover .galeri-img-overlay {
            opacity: 1;
        }

        .galeri-item-image-wrapper {
            position: relative;
            width: 100%;
            height: 240px;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .galeri-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease-out;
        }

        .galeri-item:hover img {
            transform: scale(1.08);
        }

        .galeri-img-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(52, 152, 219, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.35s ease-out;
            z-index: 5;
        }

        .galeri-img-overlay i {
            font-size: 48px;
            color: white;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .galeri-info {
            padding: 20px;
            background: white;
            min-height: 100px;
            display: flex;
            flex-direction: column;
        }

        .galeri-judul {
            font-weight: 700;
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
        }

        .galeri-desc {
            font-size: 13px;
            color: #7f8c8d;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.5;
        }

        .galeri-keterangan {
            font-size: 12px;
            color: #95a5a6;
            margin-top: auto;
            font-style: italic;
            border-top: 1px solid #ecf0f1;
            padding-top: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        footer {
            width: 100%;
            text-align: center;
            padding: 40px 20px;
            font-size: 14px;
            color: #7f8c8d;
            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid #ecf0f1;
            margin-top: 60px;
            backdrop-filter: blur(10px);
        }

        .empty-state {
            text-align: center;
            padding: 100px 20px;
            color: #95a5a6;
            background: white;
            border-radius: 16px;
            margin: 40px 0;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 24px;
            color: #bdc3c7;
            opacity: 0.6;
        }

        .empty-state p {
            font-size: 18px;
            color: #7f8c8d;
            margin: 0;
        }

        @media (max-width: 768px) {
            .galeri-header-content {
                height: 280px;
            }

            .galeri-header img {
                height: 280px;
            }

            .galeri-header-text h1 {
                font-size: 48px;
                letter-spacing: 2px;
            }

            .galeri-header-text p {
                font-size: 16px;
            }

            .galeri-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 20px;
            }

            .galeri-section {
                margin: 40px auto;
            }

            .galeri-section-title h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .galeri-grid {
                grid-template-columns: 1fr;
            }

            .galeri-header-text h1 {
                font-size: 36px;
            }

            .galeri-section-title h2 {
                font-size: 24px;
            }
        }
    </style>

    <div class="galeri-container">

        {{-- HEADER SECTION --}}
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

        {{-- GALLERY SECTION --}}
        <div class="galeri-section">
            <div class="galeri-section-title">
                <h2>Koleksi Foto</h2>
                <p>Lihat momen-momen berharga dari kegiatan Swim Base</p>
            </div>

            {{-- GRID GALERI --}}
            @if($galleries->count() > 0)
                <div class="galeri-grid">
                    @foreach($galleries as $gallery)
                        <div class="galeri-item">
                            <div class="galeri-item-image-wrapper">
                                <img src="{{ asset($gallery->gambar) }}" alt="{{ $gallery->judul }}">
                                <div class="galeri-img-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>
                            </div>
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
                    <p>Belum ada galeri tersedia</p>
                </div>
            @endif
        </div>

    </div>

    <footer>
        Copyrights © 2025 Swim Base. All Rights Reserved
    </footer>

@endsection