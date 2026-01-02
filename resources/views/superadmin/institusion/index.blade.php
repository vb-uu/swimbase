@extends('layouts.layout')

@section('title', 'Manajemen Institusi')

@section('content')
<div class="p-6 space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Institusi</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola semua institusi pendidikan yang terdaftar dalam sistem.</p>
        </div>
        <a href="{{ route('super.institutions.management.create') }}" class="px-5 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-bold text-sm transition-all flex items-center gap-2 w-fit">
            <i class="fas fa-plus"></i> Tambah Institusi
        </a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex gap-3">
        <i class="fas fa-check-circle text-emerald-500 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-emerald-700">Berhasil</h4>
            <p class="text-sm text-emerald-600 mt-1">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex gap-3">
        <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-red-700">Error</h4>
            <p class="text-sm text-red-600 mt-1">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Nama Institusi</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Kota</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Email</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($institutions as $institution)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-semibold text-slate-700">{{ $institution->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $institution->type === 'school' ? 'bg-blue-50 text-blue-600 border border-blue-200' : 'bg-purple-50 text-purple-600 border border-purple-200' }}">
                                <i class="fas {{ $institution->type === 'school' ? 'fa-school' : 'fa-graduation-cap' }}"></i>
                                {{ $institution->type === 'school' ? 'Sekolah' : 'Universitas' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $institution->city ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $institution->email }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('super.institutions.management.show', $institution->id) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg hover:bg-blue-100 font-bold text-xs transition-colors" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('super.institutions.management.edit', $institution->id) }}" class="px-3 py-1.5 bg-amber-50 text-amber-600 border border-amber-200 rounded-lg hover:bg-amber-100 font-bold text-xs transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('super.institutions.management.destroy', $institution->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus institusi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 font-bold text-xs transition-colors" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500 font-semibold">Belum ada institusi terdaftar</p>
                                <a href="{{ route('super.institutions.management.create') }}" class="mt-3 text-sm text-red-600 font-bold hover:underline">
                                    Tambah institusi pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($institutions->hasPages())
    <div class="mt-6">
        {{ $institutions->links() }}
    </div>
    @endif
</div>
@endsection
