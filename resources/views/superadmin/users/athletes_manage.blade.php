@extends('layouts.layout')

@section('title', 'Kelola Data Atlet - Super Admin')

@section('styles')
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .filter-badge {
            @apply px-4 py-2 rounded-full font-semibold text-sm transition-all cursor-pointer border-2;
        }
        .filter-badge.active {
            @apply bg-blue-500 text-white border-blue-600;
        }
        .filter-badge.inactive {
            @apply bg-white text-gray-600 border-gray-200 hover:border-gray-300;
        }
        .rank-badge {
            @apply inline-flex items-center gap-1 px-3 py-1 rounded-full font-bold text-xs uppercase tracking-wider;
        }
        .rank-1 { @apply bg-yellow-100 text-yellow-800; }
        .rank-2 { @apply bg-gray-100 text-gray-800; }
        .rank-3 { @apply bg-orange-100 text-orange-800; }
        .rank-other { @apply bg-blue-100 text-blue-800; }
    </style>
@endsection

@section('content')
    {{-- Include Detail Modal --}}
    {{-- Header --}}
    <header class="glass-effect border-b border-gray-200/60 h-24 flex flex-col justify-center px-8 sticky top-0 z-30">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800 uppercase tracking-tight">Athlete Management</h2>
                <p class="text-[10px] font-bold text-blue-600 mt-1 tracking-widest uppercase">Complete Athlete Database</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold text-blue-600">{{ $totalAthletes }}</p>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Athletes</p>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="p-8 space-y-8">
        
        {{-- Search & Filter Section --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 space-y-4">
            {{-- Search Bar --}}
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                <input type="text" id="searchInput" placeholder="Search by name, registry number, or athlete ID..." 
                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:outline-none transition-colors">
            </div>

            {{-- Filter Buttons --}}
            <div class="flex flex-wrap gap-2">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider self-center">Filter by:</span>
                <button onclick="filterByClub()" class="filter-badge active" data-filter="all">
                    <i class="fas fa-list mr-1"></i> All Athletes
                </button>
                <button onclick="filterByClub('club')" class="filter-badge inactive" data-filter="club">
                    <i class="fas fa-swimming-pool mr-1"></i> Club Athletes
                </button>
                <button onclick="filterByClub('institution')" class="filter-badge inactive" data-filter="institution">
                    <i class="fas fa-school mr-1"></i> Institution Athletes
                </button>
            </div>
        </div>

        {{-- Athletes Table --}}
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50/50 border-b border-gray-100 sticky top-0">
                        <tr>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">ID</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Athlete Name</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">DOB</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Location</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Organization</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Event/Meet</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Result</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">FINA Point</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Rank</th>
                            <th class="px-4 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($athletes as $athlete)
                        <tr class="hover:bg-blue-50/50 transition-colors athlete-row" data-type="{{ $athlete->club_id ? 'club' : 'institution' }}">
                            {{-- ID --}}
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-bold">
                                    {{ $athlete->id }}
                                </span>
                            </td>

                            {{-- Athlete Name --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($athlete->name) }}&background=3b82f6&color=fff&bold=true" 
                                         alt="{{ $athlete->name }}" class="w-10 h-10 rounded-full shadow-md border-2 border-blue-200">
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm">{{ $athlete->name }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Date of Birth --}}
                            <td class="px-4 py-4">
                                <span class="text-xs text-gray-600">
                                    @if($athlete->birth_date)
                                        {{ \Carbon\Carbon::parse($athlete->birth_date)->format('d/m/Y') }}
                                        <br><span class="text-[10px] text-gray-400">({{ \Carbon\Carbon::parse($athlete->birth_date)->age }} yrs)</span>
                                    @else
                                        N/A
                                    @endif
                                </span>
                            </td>

                            {{-- Location (Province & District) --}}
                            <td class="px-4 py-4">
                                <div class="text-xs text-gray-600">
                                    @if($athlete->club)
                                        <p class="font-semibold">{{ $athlete->club->province ?? 'N/A'}}</p>
                                        <p class="text-[10px] text-gray-500">{{ $athlete->club->city ?? 'N/A'}}</p>
                                    @elseif($athlete->institution)
                                        <p class="font-semibold text-orange-600">Institution</p>
                                        <p class="text-[10px] text-gray-500">{{ $athlete->institution->type ?? 'N/A'}}</p>
                                    @else
                                        <p class="text-gray-400 italic">N/A</p>
                                    @endif
                                </div>
                            </td>

                            {{-- Organization (Club or Institution) --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    @if($athlete->club)
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                                            <i class="fas fa-swimming-pool mr-1"></i>{{ $athlete->club->name }}
                                        </span>
                                    @elseif($athlete->institution)
                                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-bold">
                                            <i class="fas fa-school mr-1"></i>{{ $athlete->institution->name }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs italic">No organization</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Event/Meet --}}
                            <td class="px-4 py-4">
                                <div class="text-xs text-gray-600">
                                    @php
                                        $achievements = \App\Models\Achievement::where('athlete_id', $athlete->id)->with('event')->get();
                                    @endphp
                                    @if($achievements->count() > 0)
                                        @foreach($achievements->take(2) as $achievement)
                                            <p class="font-semibold text-slate-700 mb-1">{{ $achievement->event?->name ?? 'N/A' }}</p>
                                        @endforeach
                                    @else
                                        <span class="text-gray-400 text-xs italic">No events</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Result (Best Time/Score) --}}
                            <td class="px-4 py-4">
                                <div class="text-xs text-gray-600">
                                    @php
                                        $bestAchievement = \App\Models\Achievement::where('athlete_id', $athlete->id)
                                            ->whereNotNull('record_value')
                                            ->orderBy('fina_point', 'desc')
                                            ->with('event', 'category')
                                            ->first();
                                    @endphp
                                    @if($bestAchievement)

                                        <p class="font-bold text-slate-800">{{ is_numeric($bestAchievement->record_value) ? number_format((float)$bestAchievement->record_value, 2, ',', '.') : $bestAchievement->record_value }}</p>
                                    @else
                                        <span class="text-gray-400 italic">No results</span>
                                    @endif
                                </div>
                            </td>

                            {{-- FINA Point --}}
                            <td class="px-4 py-4">
                                <div class="text-xs text-gray-600">
                                    @php
                                        $finaPointAchievement = \App\Models\Achievement::where('athlete_id', $athlete->id)
                                            ->whereNotNull('fina_point')
                                            ->orderBy('fina_point', 'desc')
                                            ->first();
                                    @endphp
                                    @if($finaPointAchievement && $finaPointAchievement->fina_point)
                                        <p class="font-bold text-slate-800">{{ number_format((float)$finaPointAchievement->fina_point, 2, ',', '.') }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $finaPointAchievement->event?->name ?? '-' }}</p>
                                    @else
                                        <span class="text-gray-400 italic">-</span>
                                    @endif
                                </div>
                            </td>

                            {{-- Rank (FP - Final Position) --}}
                            <td class="px-4 py-4">
                                @php
                                    $rankAchievement = \App\Models\Achievement::where('athlete_id', $athlete->id)
                                        ->where('position', '!=', null)
                                        ->orderBy('position', 'asc')
                                        ->first();
                                    $rank = $rankAchievement?->position ?? '-';
                                @endphp
                                @if($rank !== '-')
                                    <p class="font-bold text-slate-800">#{{ $rank }}</p>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="px-6 py-12 text-center">
                                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-bold text-gray-600 mt-4">No athletes found</h3>
                                <p class="text-sm text-gray-500 mt-2">No athlete records match your search criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination Section --}}
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-8">
            <div class="text-sm text-gray-500">
                Showing <span class="font-bold">{{ $athletes->firstItem() ?? 0 }}</span> to <span class="font-bold">{{ $athletes->lastItem() ?? 0 }}</span> of <span class="font-bold">{{ $totalAthletes }}</span> athletes
            </div>
            
            <div class="flex items-center gap-2">
                {{-- Previous Button --}}
                @if($athletes->onFirstPage())
                    <button disabled class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $athletes->previousPageUrl() }}" class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @php
                    $pages = $athletes->getUrlRange(1, $athletes->lastPage());
                @endphp
                @foreach($pages as $page => $url)
                    @if($page == $athletes->currentPage())
                        <button disabled class="px-3 py-2 bg-blue-500 text-white rounded-lg font-bold">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="px-3 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Button --}}
                @if($athletes->hasMorePages())
                    <a href="{{ $athletes->nextPageUrl() }}" class="px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button disabled class="px-3 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>

        

    {{-- Detail Model --}}
    <div id="detailModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" id="detailContent">
            <!-- Details will be loaded here -->
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            document.querySelectorAll('.athlete-row').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Filter functionality
        function filterByClub(type = 'all') {
            document.querySelectorAll('.athlete-row').forEach(row => {
                if (type === 'all') {
                    row.style.display = '';
                } else {
                    row.style.display = row.dataset.type === type ? '' : 'none';
                }
            });

            // Update filter buttons
            document.querySelectorAll('.filter-badge').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>
@endsection
