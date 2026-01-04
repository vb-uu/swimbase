@extends('layouts.layout')

@section('title', 'Athlete Data Change Approvals')

@section('styles')
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .badge-pending {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        }
        .badge-approved {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }
        .badge-rejected {
            background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
        }
        .change-highlight {
            background: linear-gradient(120deg, transparent 0%, rgba(59, 130, 246, 0.1) 50%, transparent 100%);
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #3b82f6;
        }
        .old-value {
            color: #ef4444;
            text-decoration: line-through;
            opacity: 0.7;
        }
        .new-value {
            color: #10b981;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    {{-- Header --}}
    <header class="glass-effect border-b border-gray-200/60 h-20 flex items-center justify-between px-8 sticky top-0 z-30">
        <div>
            <h2 class="text-xl font-bold text-slate-800 uppercase tracking-tight">Athlete Data Approvals</h2>
            <p class="text-[10px] font-bold text-blue-600 mt-0.5 tracking-widest uppercase">Verify Change Requests</p>
        </div>

        <div class="flex items-center gap-4">
            @php $pendingCount = \App\Models\Submission::where('status', 'pending')->count(); @endphp
            <div class="flex items-center gap-3 bg-blue-50 px-4 py-2 rounded-xl border border-blue-100">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                </span>
                <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">{{ $pendingCount }} Pending</span>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="p-8 space-y-8">
        
        {{-- Filter Tabs --}}
        <div class="flex gap-3 flex-wrap">
            <a href="{{ route('verifikasi') }}" class="px-4 py-2 rounded-xl font-semibold text-sm transition-all {{ request('status') === null ? 'bg-blue-500 text-white shadow-lg' : 'bg-white text-slate-700 border border-gray-200 hover:border-blue-300' }}">
                <i class="fas fa-hourglass-half mr-2"></i> All Submissions
            </a>
            <a href="{{ route('verifikasi', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl font-semibold text-sm transition-all {{ request('status') === 'pending' ? 'bg-orange-500 text-white shadow-lg' : 'bg-white text-slate-700 border border-gray-200 hover:border-orange-300' }}">
                <i class="fas fa-clock mr-2"></i> Pending Only
            </a>
        </div>

        {{-- Submissions List --}}
        @if($submissions->count() > 0)
            <div class="space-y-6">
                @foreach($submissions as $submission)
                    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-all overflow-hidden">
                        {{-- Header --}}
                        <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                            <div class="flex items-center gap-4 flex-1">
                                {{-- Avatar & Info --}}
                                <div class="flex items-center gap-4">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($submission->athlete->name ?? 'Unknown') }}&background=3b82f6&color=fff&bold=true" 
                                         alt="Athlete" class="w-12 h-12 rounded-full shadow-md border-2 border-blue-200">
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm">{{ $submission->athlete->name ?? 'Unknown Athlete' }}</h4>
                                        <p class="text-xs text-gray-500">{{ $submission->athlete->registry_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                
                                {{-- Organization --}}
                                <div class="ml-4 hidden md:block">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Organization</p>
                                    <p class="text-sm font-semibold text-slate-700">
                                        @if($submission->club)
                                            <i class="fas fa-swimming-pool mr-2 text-blue-600"></i>{{ $submission->club->name }}
                                        @elseif($submission->institution)
                                            <i class="fas fa-school mr-2 text-orange-600"></i>{{ $submission->institution->name }}
                                        @elseif($submission->athlete->institution)
                                            <i class="fas fa-school mr-2 text-orange-600"></i>{{ $submission->athlete->institution->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Status Badge --}}
                            <div class="flex items-center gap-3">
                                <span class="px-4 py-2 rounded-full text-white text-xs font-bold uppercase tracking-wider
                                    @if($submission->status === 'pending') badge-pending
                                    @elseif($submission->status === 'approved') badge-approved
                                    @else badge-rejected @endif">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="p-6 space-y-6">
                            {{-- Change Type & Reason --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Change Type</p>
                                    <p class="text-sm font-semibold text-slate-800 bg-blue-50 px-3 py-2 rounded-lg inline-block">
                                        <i class="fas fa-exchange-alt mr-2 text-blue-600"></i>{{ ucfirst(str_replace('_', ' ', $submission->submission_type)) }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Submission Date</p>
                                    <p class="text-sm font-semibold text-slate-800">{{ $submission->created_at->format('d M Y - H:i') }}</p>
                                </div>
                            </div>

                            {{-- Reason --}}
                            @if($submission->reason)
                                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                                    <p class="text-xs font-bold text-amber-700 uppercase tracking-widest mb-1">Reason for Change</p>
                                    <p class="text-sm text-amber-900">{{ $submission->reason }}</p>
                                </div>
                            @endif

                            {{-- Data Changes --}}
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Data Changes</p>
                                <div class="space-y-3">
                                    @if($submission->new_data && is_array($submission->new_data))
                                        @foreach($submission->new_data as $field => $newValue)
                                            @php
                                                $oldValue = $submission->athlete->{$field} ?? 'N/A';
                                                $fieldLabel = ucfirst(str_replace('_', ' ', $field));
                                            @endphp
                                            <div class="change-highlight">
                                                <p class="text-xs font-bold text-gray-600 mb-2">{{ $fieldLabel }}</p>
                                                <div class="flex items-center gap-3 text-sm">
                                                    <span class="old-value">{{ $oldValue }}</span>
                                                    <i class="fas fa-arrow-right text-gray-400"></i>
                                                    <span class="new-value">{{ $newValue }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-sm text-gray-500 italic">No data changes recorded</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Approval Notes (if already processed) --}}
                            @if($submission->status !== 'pending' && $submission->notes)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <p class="text-xs font-bold text-gray-600 uppercase tracking-widest mb-1">Approval Notes</p>
                                    <p class="text-sm text-gray-700">{{ $submission->notes }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Actions --}}
                        @if($submission->status === 'pending')
                            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex gap-3">
                                <form action="{{ route('verifikasi.setujui', $submission->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 group">
                                        <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i> Approve Change
                                    </button>
                                </form>

                                <button onclick="openRejectModal({{ $submission->id }})" class="flex-1 px-4 py-3 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-bold rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 group">
                                    <i class="fas fa-times-circle group-hover:scale-110 transition-transform"></i> Reject Change
                                </button>
                            </div>
                        @else
                            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                                <p class="text-xs text-gray-600">
                                    <i class="fas fa-user-check mr-2 text-blue-600"></i>
                                    Processed by: <span class="font-semibold">{{ $submission->approver->name ?? 'System' }}</span>
                                    on {{ $submission->updated_at->format('d M Y') }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if(method_exists($submissions, 'links'))
                <div class="flex justify-center mt-8">
                    {{ $submissions->links('pagination::tailwind') }}
                </div>
            @endif
        @else
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-12 text-center">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-600 mb-2">No Submissions Found</h3>
                <p class="text-gray-500">There are no athlete data change requests to review at this time.</p>
            </div>
        @endif
    </main>

    {{-- Reject Model --}}
    <div id="rejectModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-rose-600 px-6 py-4">
                <h3 class="text-lg font-bold text-white">Reject Submission</h3>
            </div>
            <form id="rejectForm" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-bold text-gray-700 block mb-2">Reason for Rejection</label>
                    <textarea name="notes" placeholder="Explain why this change request is being rejected..." 
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-red-500 focus:outline-none resize-none" 
                              rows="4" required></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold rounded-xl transition-all">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-600 hover:to-rose-700 text-white font-bold rounded-xl transition-all">
                        Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentSubmissionId = null;

        function openRejectModal(submissionId) {
            currentSubmissionId = submissionId;
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');
            form.action = `{{ route('verifikasi.tolak', ':id') }}`.replace(':id', submissionId);
            modal.classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            currentSubmissionId = null;
        }

        document.getElementById('rejectModal').addEventListener('click', (e) => {
            if (e.target.id === 'rejectModal') {
                closeRejectModal();
            }
        });
    </script>
@endsection
