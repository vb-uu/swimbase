@extends('layouts.layout')

@section('title', 'Verifikasi - Swim Base')

@section('content')
    @include('layouts.sidebar.sidebar')

    <style>
                    /* ====== WRAPPER ====== */
                    .content-wrapper {
                        margin-left: 250px; 
                        padding: 20px;
                        background: #f8f9fc;
                        min-height: 100vh;
                    }

                    /* ====== TABLE ====== */
                    .table-wrapper {
                        background: white;
                        padding: 20px;
                        margin-top: 10px;
                        border: 1px solid #d3d3d3;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                        font-size: 15px;
                    }

                    thead tr {
                        background: #000;
                        color: #fff;
                        text-align: left;
                    }

                    th, td {
                        padding: 10px 12px;
                        border-bottom: 1px solid #ccc;
                    }

                    tbody tr:hover {
                        background: #f2f2f2;
                    }

                    /* ====== ACTION BUTTON ====== */
                    td .btn-action {
                        text-decoration: none;
                        font-weight: 550;
                        margin-right: 10px;
                    }

                    td .edit {
                        color: #2980b9;
                    }

                    td .delete {
                        color: #c0392b;
                    }

                    td .btn-action:hover {
                        text-decoration: underline;
                    }
                </style>

                <div class="content-wrapper">

                    <!-- TABLE -->
                    <div class="table-wrapper">
                        <table>
                            <thead>
                               <tr>
                                    <th>No</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Tipe Pengajuan</th>
                                    <th>Klub</th>
                                    <th>Atlet</th>
                                    <th>Ringkasan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($submissions as $index => $submission)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $submission->created_at->format('d-m-Y') }}</td>
                                        <td>{{ ucfirst($submission->submission_type) }}</td>
                                        <td>{{ $submission->club->nama_klub ?? '-' }}</td>
                                        <td>{{ $submission->athlete->nama_atlet ?? '-' }}</td>
                                        <td>
                                            @if($submission->submission_type === 'update')
                                                Update Data
                                            @elseif($submission->submission_type === 'delete')
                                                Hapus Data
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge" style="padding: 5px 10px; border-radius: 5px;
                                                @if($submission->status === 'pending') background: #fff3cd; color: #856404;
                                                @elseif($submission->status === 'approved') background: #d4edda; color: #155724;
                                                @else background: #f8d7da; color: #721c24;
                                                @endif">
                                                {{ ucfirst($submission->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($submission->status === 'pending')
                                                <form action="{{ route('verifikasi.setujui', $submission->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button class="btn-action edit" type="submit">Setujui</button>
                                                </form>

                                                <form action="{{ route('verifikasi.tolak', $submission->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button class="btn-action delete" type="submit"
                                                        onclick="return confirm('Yakin ingin menolak data ini?')">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @else
                                                <span style="color: #7f8c8d;">{{ ucfirst($submission->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" style="text-align: center; color: #7f8c8d;">Tidak ada pengajuan</td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
@endsection
