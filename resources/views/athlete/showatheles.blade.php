@extends('layouts.layout')

@section('title', 'Event History - ' . $athlete->name)

@section('content')
<div class="p-6 space-y-6">
    
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Riwayat Event Atlet</h1>
            <p class="text-sm text-slate-500 mt-1">Lihat semua partisipasi event dan prestasi</p>
        </div>
    </div>

    {{-- Athlete Info Card --}}
    <div class="bg-white rounded-3xl border drop-shadow-2xl h-32">
        <div class="p-10 -mt-7 relative ">
            <div class="flex items-end gap-4 mb-6">
                <div class="w-24 h-24 rounded-xl bg-red-100 flex items-center justify-center text-red-600 font-bold text-4xl border-4 border-white shadow-lg">
                    {{ substr($athlete->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">{{ $athlete->name }}</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-venus-mars"></i> 
                        {{ $athlete->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                        | 
                        <i class="fas fa-birthday-cake"></i> 
                        {{ \Carbon\Carbon::parse($athlete->birth_date)->format('d M Y') }}
                    </p>
                    @if($athlete->club)
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-building"></i> 
                            {{ $athlete->club->name }}
                        </p>
                    @endif
                    @if($athlete->institutions->count() > 0)
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-school"></i> 
                            {{ $athlete->institutions->pluck('name')->join(', ') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Event History by Category --}}
    @if($achievements->count() > 0)
        @php
            // Group achievements by category
            $achievementsByCategory = $achievements->groupBy(function($item) {
                return $item->category->name;
            });
        @endphp

        @foreach($achievementsByCategory as $categoryName => $categoryAchievements)
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden drop-shadow-2xl">
                {{-- Category Header --}}
                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white">{{ $categoryName }} <span class="text-indigo-200 text-sm font-normal">({{ $categoryAchievements->first()->category->description }})</span></h3>
                    <p class="text-indigo-100 text-sm mt-1">Total Event: {{ $categoryAchievements->count() }}</p>
                </div>

                {{-- Events Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Nama Event</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Lokasi Event</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Posisi</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Record</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase">Poin FINA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($categoryAchievements->sortByDesc('date') as $achievement)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    {{-- Event Name --}}
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $achievement->event->name }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $achievement->event->slug }}</p>
                                        </div>
                                    </td>

                                    {{-- Event Location --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-map-pin text-red-500"></i>
                                            <span class="text-gray-700">{{ $achievement->event->location }}</span>
                                        </div>
                                    </td>

                                    {{-- Date --}}
                                    <td class="px-6 py-4">
                                        <span class="text-gray-700">{{ \Carbon\Carbon::parse($achievement->date)->format('d M Y') }}</span>
                                    </td>

                                    {{-- Category --}}
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                                            {{ $achievement->category->name }}
                                        </span>
                                    </td>

                                    {{-- Position/Rank --}}
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-bold 
                                            @if($achievement->position == 1)
                                                bg-yellow-100 text-yellow-800
                                            @elseif($achievement->position == 2)
                                                bg-gray-100 text-gray-800
                                            @elseif($achievement->position == 3)
                                                bg-orange-100 text-orange-800
                                            @else
                                                bg-blue-100 text-blue-800
                                            @endif
                                        ">
                                            <i class="fas fa-medal"></i>
                                            #{{ $achievement->position }}
                                        </span>
                                    </td>

                                    {{-- Record --}}
                                    <td class="px-6 py-4">
                                        @if($achievement->record_value)
                                            <span class="font-mono font-semibold text-gray-800">{{ $achievement->record_value }}</span>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>

                                    {{-- FINA Points --}}
                                    <td class="px-6 py-4">
                                        @if($achievement->fina_point)
                                            <span class="font-semibold text-gray-800">{{ $achievement->fina_point }}</span>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        {{-- No Data --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12">
            <div class="text-center">
                <i class="fas fa-inbox text-gray-300 text-6xl mb-4 block"></i>
                <h3 class="text-xl font-bold text-gray-500 mb-2">Belum Ada Riwayat Event</h3>
                <p class="text-gray-400">Atlet ini belum memiliki riwayat partisipasi event.</p>
            </div>
        </div>
    @endif
</div>
@endsection
