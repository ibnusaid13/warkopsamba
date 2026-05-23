@extends('layouts.dashboard')

@section('title', 'Manajemen Galeri')
@section('page-title', 'Manajemen Galeri')
@section('page-subtitle', 'Upload dan kelola foto suasana Warkop Samba')

@section('content')

<div class="flex justify-end mb-6">
    <a href="{{ route('admin.galleries.create') }}" class="btn-primary inline-flex items-center gap-2">
        <span>📷</span> Upload Foto
    </a>
</div>

@if($galleries->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($galleries as $gallery)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm group">
                <div class="relative aspect-square overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}"
                         alt="{{ $gallery->deskripsi ?? 'Foto galeri' }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-3">
                    @if($gallery->deskripsi)
                        <p class="text-sm text-gray-600 truncate">{{ $gallery->deskripsi }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-1">{{ $gallery->created_at->format('d M Y') }}</p>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST"
                          onsubmit="return confirm('Hapus foto ini?')" class="mt-2">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-full text-xs text-red-500 hover:bg-red-50 py-1 rounded-lg transition-colors font-semibold">
                            🗑️ Hapus Foto
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $galleries->links() }}</div>
@else
    <div class="bg-white rounded-2xl p-16 text-center border border-gray-100">
        <span class="text-5xl">📷</span>
        <p class="text-gray-500 mt-3">Belum ada foto galeri.</p>
        <a href="{{ route('admin.galleries.create') }}" class="btn-primary mt-4 inline-block px-6 py-2">
            Upload Sekarang
        </a>
    </div>
@endif

@endsection