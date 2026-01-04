@extends('layouts.layout')

@section('title', 'Manajemen Event - Swim Base')

@section('content')
    <style>
        .content-wrapper {
            margin-left: 250px;
            padding: 30px;
            background: #f8f9fc;
            min-height: 100vh;
        }

        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .btn-primary {
            background: #e63946;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #c1121f;
        }

        .table-wrapper {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr {
            background: #2c3e50;
            color: white;
            text-align: left;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-upcoming {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-ongoing {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge-completed {
            background: #e8f5e9;
            color: #388e3c;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-edit:hover {
            background: #2980b9;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
    </style>

    <div class="flex-1">

        @if (session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-wrapper">
            @if ($events->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $index => $event)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $event->name }}</strong></td>
                                <td>{{ $event->category->name ?? '-' }}</td>
                                <td>{{ $event->location }}</td>
                                <td>{{ $event->start_date->format('d-m-Y') }}</td>
                                <td>{{ $event->end_date->format('d-m-Y') }}</td>
                                <td>
                                    <span class="badge badge-{{ $event->status }}">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if(Auth::check() && (Auth::user() instanceof \App\Models\Admin || Auth::user() instanceof \App\Models\SuperAdmin))
                                        <div class="action-links">
                                            <a href="{{ route('event.edit', $event->id) }}" class="btn-action btn-edit">Edit</a>
                                            <form action="{{ route('event.destroy', $event->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">
                    <p>Belum ada event. <a href="{{ route('event.create') }}">Buat event baru</a></p>
                </div>
            @endif
        </div>
    </div>
@endsection
