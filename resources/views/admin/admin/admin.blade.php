@extends('layouts.layout')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .hover-card {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .hover-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
    }
    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(20px);
    }
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0" style="min-height: calc(100vh - 70px);">
        {{-- Sidebar --}}
        <div class="col-md-2 bg-white border-end py-4 d-flex flex-column align-items-center">


            {{-- Error Message --}}
            @if(isset($error))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> {{ $error }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            </div>

            <div class="row g-4">
                @forelse ($registrations ?? collect() as $index => $reg)
                <div class="col-md-6 animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                    {{-- Card clicks to History Page --}}
                    <div class="card border-0 shadow-sm rounded-4 h-100 hover-card" style="min-height: 250px; cursor: pointer;" onclick="@if(Route::has('admin.history')) window.location.href='{{ route('admin.history', $reg->id ?? 0) }}'; @else alert('History page not available'); @endif">
                        <div class="card-body p-4 position-relative d-flex flex-column">
                            <h5 class="card-title text-center fw-bold mb-4">Registration #{{ $reg->id ?? 'N/A' }}</h5>

                            <div class="d-flex flex-column gap-2 mb-4">
                                <span class="text-secondary fw-bold text-dark">{{ $reg->athlete_name ?? 'N/A' }}</span>
                                <span class="text-secondary">Meet: {{ $reg->meet_name ?? 'N/A' }}</span>
                                <span class="text-secondary">Event: {{ $reg->event_name ?? 'N/A' }}</span>
                                <span class="text-secondary small">Status:
                                    <span class="badge {{ ($reg->status ?? '') == 'Paid' ? 'bg-success' : 'bg-warning' }}">{{ $reg->status ?? 'N/A' }}</span>
                                </span>
                            </div>

                            <div class="mt-auto text-center d-flex justify-content-center gap-2">
                                @php
                                    $combinedName = ($reg->meet_name ?? '') . ' ' . ($reg->event_name ?? '');
                                    $hasCert = isset($validEvents) ? (in_array($reg->event_name ?? '', $validEvents) || in_array($combinedName, $validEvents)) : false;
                                @endphp

                                @if(($reg->status ?? '') === 'Paid')
                                    {{-- Paid/Verified: Show Certificate Options --}}
                                    @if($hasCert)
                                        <button class="btn text-white fw-bold px-4 py-2 rounded-3 shadow-sm w-100" style="background: linear-gradient(180deg, #A93333 0%, #8B1A1A 100%);" onclick="event.stopPropagation(); @if(Route::has('certificate.show.registration')) window.open('{{ route('certificate.show.registration', $reg->id ?? 0) }}', '_blank'); @else alert('Certificate view not available'); @endif">
                                            <i class="bi bi-file-earmark-text me-2"></i> View Certificate
                                        </button>
                                    @else
                                        <button class="btn btn-light text-muted fw-bold px-4 py-2 rounded-3 shadow-sm w-100" disabled>
                                            <i class="bi bi-clock me-2"></i> No Certificate
                                        </button>
                                    @endif
                                @else
                                    {{-- Pending/Waiting: Show Status --}}
                                    <button class="btn btn-light text-warning fw-bold px-4 py-2 rounded-3 shadow-sm w-100" disabled style="background-color: #fff3cd; border: 1px solid #ffeeba;">
                                        <i class="bi bi-hourglass-split me-2"></i> Waiting Validation
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <p class="text-white fs-5">No registrations found.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
