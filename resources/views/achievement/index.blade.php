@extends('layouts.layout')

@section('title', 'Prestasi Saya - Swim Base')

@section('content')
    @include('layouts.sidebar.club')

    <style>
        .content-wrapper {
            margin-left: 288px;
            padding: 30px;
            background: #f8f9fc;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .achievement-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #e63946;
        }

        .achievement-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .medal-badge {
            display: inline-block;
            font-size: 32px;
            margin-bottom: 12px;
        }

        .medal-gold {
            color: #FFD700;
        }

        .medal-silver {
            color: #C0C0C0;
        }

        .medal-bronze {
            color: #CD7F32;
        }

        .achievement-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0 0 8px 0;
        }

        .achievement-card p {
            font-size: 14px;
            color: #7f8c8d;
            margin: 5px 0;
        }

        .achievement-meta {
            display: flex;
            gap: 15px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #ecf0f1;
        }

        .meta-item {
            font-size: 12px;
            color: #95a5a6;
        }

        .meta-item strong {
            color: #2c3e50;
        }

        .no-data {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            color: #7f8c8d;
        }

        .no-data i {
            font-size: 48px;
            color: #bdc3c7;
            display: block;
            margin-bottom: 15px;
        }

        .table-wrapper {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr {
            background: #2c3e50;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-gold {
            background: #FFF8DC;
            color: #DAA520;
        }

        .badge-silver {
            background: #F5F5F5;
            color: #666;
        }

        .badge-bronze {
            background: #FFF4E6;
            color: #CD7F32;
        }

        .view-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: flex-end;
        }

        .toggle-btn {
            padding: 8px 16px;
            border: 1px solid #bdc3c7;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }

        .toggle-btn.active {
            background: #e63946;
            color: white;
            border-color: #e63946;
        }

        .toggle-btn:hover {
            border-color: #e63946;
        }
    </style>

    <div class="content-wrapper">
        <div class="page-header">
            <h2>Prestasi Saya</h2>
        </div>

        @if ($achievements->count() > 0)
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Atlet</th>
                            <th>Event</th>
                            <th>Medali</th>
                            <th>Posisi</th>
                            <th>Rekor</th>
                            <th>Tanggal</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($achievements as $index => $achievement)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $achievement->athlete->nama_atlet ?? '-' }}</td>
                                <td>{{ $achievement->event->name ?? '-' }}</td>
                                <td>
                                    @if ($achievement->medal)
                                        <span class="badge badge-{{ strtolower($achievement->medal) }}">
                                            {{ $achievement->medal }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $achievement->position ?? '-' }}</td>
                                <td>{{ $achievement->record_value ?? '-' }}</td>
                                <td>{{ $achievement->date->format('d-m-Y') }}</td>
                                <td>{{ Str::limit($achievement->notes, 30) ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-data">
                <i class="fas fa-trophy"></i>
                <p>Belum ada prestasi yang tercatat</p>
                <small>Prestasi Anda akan muncul di sini setelah berpartisipasi dalam event</small>
            </div>
        @endif
    </div>
@endsection
