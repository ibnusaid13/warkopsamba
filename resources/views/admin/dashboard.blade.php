@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang kembali, ' . auth()->user()->name . '!')

@section('content')

{{-- STATS CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-3xl">🍜</span>
            <span class="text-samba-coffee font-bold text-2xl">{{ $stats['total_menu'] }}</span>
        </div>
        <p class="text-gray-600 font-medium">Total Menu</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-3xl">📷</span>
            <span class="text-samba-coffee font-bold text-2xl">{{ $stats['total_gallery'] }}</span>
        </div>
        <p class="text-gray-600 font-medium">Foto Galeri</p>
    </div>
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-3xl">✉️</span>
            <span class="text-samba-coffee font-bold text-2xl">{{ $stats['total_pesan'] }}</span>
        </div>
        <p class="text-gray-600 font-medium">Total Pesan</p>
    </div>
    <div class="bg-red-50 rounded-2xl p-6 border border-red-100 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <span class="text-3xl">🔔</span>
            <span class="text-red-600 font-bold text-2xl">{{ $stats['pesan_belum_baca'] }}</span>
        </div>
        <p class="text-red-600 font-medium">Pesan Belum Dibaca</p>
    </div>
</div>

{{-- PESAN TERBARU --}}
@if($pesanTerbaru->count() > 0)
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
    <div class="flex items-center justify-between p-6 border-b border-gray-100">
        <h2 class="font-display text-lg font-bold text-samba-dark">Pesan Terbaru (Belum Dibaca)</h2>
        <a href="{{ route('admin.contacts.index') }}" class="text-samba-coffee text-sm hover:underline font-semibold">
            Lihat Semua →
        </a>
    </div>
    <div class="divide-y divide-gray-50">
        @foreach($pesanTerbaru as $pesan)
            <div class="p-5 hover:bg-gray-50 transition-colors">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="font-semibold text-samba-dark">{{ $pesan->nama }}</span>
                        <span class="text-gray-400 text-sm ml-2">{{ $pesan->email }}</span>
                    </div>
                    <span class="text-gray-400 text-xs">{{ $pesan->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-600 text-sm mt-1 line-clamp-2">{{ $pesan->pesan }}</p>
            </div>
        @endforeach
    </div>
</div>
@else
    <div class="bg-white rounded-2xl p-12 text-center border border-gray-100">
        <span class="text-5xl">✉️</span>
        <p class="text-gray-500 mt-3">Tidak ada pesan baru. Semua sudah dibaca!</p>
    </div>
@endif

@endsection