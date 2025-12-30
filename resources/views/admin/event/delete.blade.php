@extends('layouts.layout')

@section('title', 'Hapus Event - Swim Base')

@section('content')
    @include('layouts.sidebar.sidebar')

    <style>
        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
            background: #f8f9fc;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .delete-card {
            background: white;
            width: 500px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .delete-card h2 {
            color: #e74c3c;
            margin-bottom: 15px;
            font-size: 22px;
        }

        .delete-card p {
            color: #7f8c8d;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .delete-info {
            background: #fdeef2;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 14px;
            text-align: left;
        }

        .delete-info strong {
            display: block;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .delete-info p {
            margin: 5px 0;
            color: #555;
        }

        .delete-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn-cancel {
            background: #95a5a6;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-delete {
            background: #e74c3c;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
        }

        .btn-delete:hover {
            background: #c0392b;
        }
    </style>

    <div class="content-wrapper">
        <div class="delete-card">
            <h2>⚠️ Hapus Event</h2>
            <p>Apakah kamu yakin ingin menghapus event ini?</p>

            <div class="delete-info">
                <strong>Nama Event:</strong>
                <p>{{ $event->name }}</p>

                <strong>Kategori:</strong>
                <p>{{ $event->category->nama_kategori ?? '-' }}</p>

                <strong>Tanggal:</strong>
                <p>{{ $event->start_date->format('d-m-Y') }} s/d {{ $event->end_date->format('d-m-Y') }}</p>

                <strong>Lokasi:</strong>
                <p>{{ $event->location }}</p>
            </div>

            <form action="{{ route('event.destroy', $event->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="delete-actions">
                    <a href="{{ route('event.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-delete">Hapus Event</button>
                </div>
            </form>
        </div>
    </div>
@endsection
