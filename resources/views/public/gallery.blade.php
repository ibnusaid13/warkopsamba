@extends('layouts.app')

@section('title', 'Galeri Suasana')

@section('content')

{{-- HERO SECTION DENGAN BANNER LATAR BELAKANG --}}
<section class="relative bg-stone-900 py-28 text-center overflow-hidden">
    {{-- Container Gambar Banner --}}
    <div class="absolute inset-0">
        {{-- Panggil file gambar banner warkop Anda di sini --}}
        <img src="{{ asset('img/bannergaleri.jpg') }}" alt="Suasana Warkop Samba" class="w-full h-full object-cover opacity-100 filter brightness-75 contrast-105">
    </div>
    {{-- Overlay Gradient Gelap Khas Warkop Malam Hari --}}
    <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/60 to-stone-900/40"></div>
    
    {{-- Konten Teks Hero --}}
    <div class="relative z-10 max-w-4xl mx-auto px-4">
        <span class="inline-block px-5 py-1.5 rounded-full bg-amber-800/20 border border-amber-500/30 text-amber-400 font-bold text-sm tracking-widest uppercase mb-6 backdrop-blur-sm">
            Nostalgia & Cerita
        </span>
        <h1 class="font-display text-5xl md:text-6xl font-bold text-white mb-4 tracking-tight drop-shadow-md">Galeri Suasana</h1>
        <p class="text-stone-300 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
            Momen mabar, nobar, dan nongkrong asik di Warkop Samba.
        </p>
    </div>
</section>

{{-- SEKSI DAFTAR FOTO (MASONRY GRID) --}}
<section class="py-16 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($galleries->count() > 0)
            <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @foreach($galleries as $gallery)
                    <div class="break-inside-avoid group relative rounded-xl overflow-hidden cursor-pointer bg-stone-200 border border-stone-100 shadow-sm"
                         onclick="openLightbox('{{ asset('storage/' . $gallery->image_path) }}', '{{ $gallery->deskripsi ?? '' }}')">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                             alt="{{ $gallery->deskripsi ?? 'Foto Warkop Samba' }}"
                             class="w-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @if($gallery->deskripsi)
                            <div class="absolute inset-0 bg-stone-950 bg-opacity-0 group-hover:bg-opacity-70
                                         transition-all duration-300 flex items-end p-4">
                                <p class="text-white text-sm font-medium opacity-0 group-hover:opacity-100 transition-opacity duration-300 leading-snug">
                                    {{ $gallery->deskripsi }}
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $galleries->links() }}
            </div>
        @else
            <div class="text-center py-24 bg-white rounded-3xl border border-stone-200 shadow-sm max-w-xl mx-auto">
                <span class="text-6xl filter drop-shadow-sm">📷</span>
                <p class="text-stone-500 mt-5 text-lg font-medium">Belum ada foto galeri. Segera menyusul!</p>
            </div>
        @endif
    </div>
</section>

{{-- LIGHTBOX MODAL --}}
<div id="lightbox" class="fixed inset-0 z-50 bg-black bg-opacity-95 hidden flex items-center justify-center p-4 backdrop-blur-sm"
     onclick="closeLightbox()">
    <div class="max-w-4xl w-full text-center relative" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="" class="max-h-[85vh] object-contain rounded-xl mx-auto shadow-2xl">
        <p id="lightbox-caption" class="text-stone-200 mt-4 text-base font-medium tracking-wide max-w-2xl mx-auto"></p>
        
        {{-- Tombol Tutup Modern --}}
        <button onclick="closeLightbox()" class="absolute -top-12 right-0 md:-right-12 text-white/80 hover:text-white text-3xl p-2 transition-colors">✕</button>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openLightbox(src, caption) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endpush