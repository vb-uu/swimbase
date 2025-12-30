@extends('layouts.layout')

@section('title', 'Hapus Galeri')

@section('content')
<div class="min-h-screen bg-gray-900 pt-24 pb-12 flex items-center justify-center">
    <div class="max-w-md w-full">
        {{-- Confirmation Box --}}
        <div class="bg-slate-800 rounded-lg p-8 shadow-lg text-center">
            <div class="mb-6">
                <i class="fas fa-trash-alt text-6xl text-red-500"></i>
            </div>

            <h1 class="text-2xl font-bold text-white mb-2">Hapus Galeri?</h1>
            <p class="text-gray-400 mb-6">Tindakan ini tidak dapat dibatalkan. Galeri akan dihapus secara permanen dari sistem.</p>

            {{-- Buttons --}}
            <div class="flex gap-4">
                <a href="{{ route('gallery.index') }}" class="flex-1 bg-slate-700 hover:bg-slate-600 text-white py-3 px-6 rounded-lg font-semibold transition-all">
                    <i class="fas fa-times"></i> Batal
                </a>
                <form action="{{ route('gallery.destroy', $gallery->id ?? '') }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-6 rounded-lg font-semibold transition-all">
                        <i class="fas fa-check"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
