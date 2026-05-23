@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- HERO SECTION : CLEAN & AIRY --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-stone-50">
    
    {{-- Background Gambar Banner --}}
    <div class="absolute inset-0">
        {{-- Menambahkan brightness-95 dan saturate-105 agar warna gambar lebih hidup dan tidak pucat --}}
        <img src="{{ asset('img/bannerwarkop.png') }}" alt="Banner Warkop Samba" class="w-full h-full object-cover scale-105 object-center transform origin-bottom brightness-95 saturate-105">
    </div>
    
    {{-- Gradasi putih difokuskan murni hanya di belakang teks, sisanya transparan agar gambar terlihat jelas --}}
    <div class="absolute inset-0 bg-gradient-to-r from-stone-50/95 via-stone-50/10 to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 z-10 w-full flex flex-col justify-center">
        <div class="max-w-3xl">
            {{-- Badge Status --}}
            <div class="inline-flex items-center gap-2 bg-white/70 backdrop-blur-md border border-stone-200 text-stone-700 text-sm font-bold px-5 py-2.5 rounded-full mb-8 shadow-sm tracking-wide">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                Buka 11:00 – 02:00 WIB
            </div>
            
            <h1 class="font-display text-5xl md:text-7xl lg:text-8xl font-bold text-stone-900 leading-[1.1] mb-6 tracking-tight">
                Nongkrong<br>
                <span class="text-amber-800">Asik</span> di<br>
                Warkop Samba
            </h1>
            
            <p class="text-stone-700 text-lg md:text-xl leading-relaxed mb-10 max-w-xl font-medium">
                Dari kopi hitam tubruk hingga sajian hangat tengah malam. Ruang nyaman yang bersih, lega, dan estetis untuk menemani waktu santaimu.
            </p>
            
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('menu') }}" class="bg-amber-800 text-white text-lg font-bold px-8 py-3.5 rounded-full hover:bg-amber-900 shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 tracking-wide">
                    Lihat Menu →
                </a>
                <a href="{{ route('contact') }}" class="bg-white/60 border border-stone-200 text-stone-800 text-lg font-bold px-8 py-3.5 rounded-full hover:bg-white hover:border-stone-300 shadow-sm transition-all duration-300 backdrop-blur-sm tracking-wide">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ABOUT SECTION : MINIMALIST --}}
<section class="py-24 bg-white border-t border-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            {{-- Teks About --}}
            <div class="order-2 lg:order-1">
                <div class="flex items-center gap-4 mb-6">
                    <div class="h-px w-12 bg-amber-800"></div>
                    <span class="text-amber-800 font-bold tracking-widest uppercase text-xs">Esensi Kami</span>
                </div>
                
                <h2 class="font-display text-4xl md:text-5xl font-bold text-stone-800 leading-tight mb-6">
                    Sederhana, Bersih, <br>& Nyaman.
                </h2>
                
                <div class="space-y-4 text-stone-600 leading-relaxed text-lg mb-10">
                    <p>
                        Warkop Samba didesain untuk menjadi ruang pelarian yang tenang dari hiruk-pikuk kota. Tidak berantakan, cerah, dan hangat.
                    </p>
                    <p>
                        Tempat ideal di mana setiap kursi disusun rapi, cahaya natural masuk dengan lembut, dan kopi diseduh dengan penuh perhitungan.
                    </p>
                </div>

                {{-- Clean Stats --}}
                <div class="grid grid-cols-3 gap-6 py-6 border-y border-stone-100">
                    <div>
                        <div class="font-display text-4xl font-bold text-stone-800 mb-1">50+</div>
                        <div class="text-sm font-medium text-stone-500 uppercase tracking-wider">Varian Rasa</div>
                    </div>
                    <div>
                        <div class="font-display text-4xl font-bold text-stone-800 mb-1">15h</div>
                        <div class="text-sm font-medium text-stone-500 uppercase tracking-wider">Jam Buka</div>
                    </div>
                    <div>
                        <div class="font-display text-4xl font-bold text-stone-800 mb-1">100%</div>
                        <div class="text-sm font-medium text-stone-500 uppercase tracking-wider">Estetik</div>
                    </div>
                </div>
            </div>

            {{-- FOTO-FOTO WARKOP (Grid Aesthetic Clean) --}}
            <div class="order-1 lg:order-2 grid grid-cols-2 gap-4 sm:gap-6 relative">
                <div class="space-y-4 sm:space-y-6 translate-y-8">
                    <div class="rounded-3xl overflow-hidden aspect-[4/5] shadow-sm border border-stone-100">
                        <img src="{{ asset('img/suasana-dalam.jpeg') }}" alt="Suasana Warkop" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="rounded-3xl overflow-hidden aspect-square shadow-sm border border-stone-100">
                        <img src="{{ asset('img/estalase-minuman.jpeg') }}" alt="Etalase" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
                <div class="space-y-4 sm:space-y-6">
                    <div class="rounded-3xl overflow-hidden aspect-square shadow-sm border border-stone-100">
                        <img src="{{ asset('img/depan-warkop.jpeg') }}" alt="Tampak Depan" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="rounded-3xl overflow-hidden aspect-[4/5] shadow-sm border border-stone-100">
                        <img src="{{ asset('img/depan.jpeg') }}" alt="Depan" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

{{-- HIGHLIGHT MENU SECTION : WARM PALETTE --}}
@if($menuHighlights->count() > 0)
<section class="py-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <span class="text-amber-800 font-bold tracking-widest uppercase text-xs mb-2 block">Cita Rasa Kami</span>
                <h2 class="font-display text-4xl md:text-5xl font-bold text-stone-800">Menu Elegan</h2>
            </div>
            <a href="{{ route('menu') }}" class="inline-flex items-center gap-2 font-bold text-amber-800 hover:text-amber-900 transition-colors group">
                Eksplorasi Rasa 
                <span class="transform group-hover:translate-x-1 transition-transform">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($menuHighlights as $menu)
                <div class="bg-white rounded-3xl overflow-hidden shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_8px_30px_-10px_rgba(0,0,0,0.1)] transition-all duration-300 transform hover:-translate-y-1 border border-stone-100 flex flex-col group relative">
                    
                    <div class="absolute top-4 left-4 z-20">
                        <span class="bg-white/90 backdrop-blur-sm text-stone-600 border border-stone-100 px-3 py-1.5 rounded-full text-xs font-bold tracking-widest uppercase shadow-sm">
                            {{ $menu->kategori }}
                        </span>
                    </div>

                    <div class="h-56 bg-stone-100 flex items-center justify-center overflow-hidden relative">
                        @if($menu->image_path)
                            <img src="{{ asset('storage/' . $menu->image_path) }}"
                                 alt="{{ $menu->nama_menu }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        @else
                            <span class="text-6xl opacity-40 group-hover:scale-110 transition-transform duration-500">☕</span>
                        @endif
                    </div>

                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-display font-bold text-stone-800 text-xl leading-tight mb-2 group-hover:text-amber-800 transition-colors">{{ $menu->nama_menu }}</h3>
                        
                        @if($menu->deskripsi)
                            <p class="text-stone-500 text-sm leading-relaxed line-clamp-2 mb-4">
                                {{ $menu->deskripsi }}
                            </p>
                        @endif
                        
                        <div class="mt-auto pt-4 border-t border-dashed border-stone-200">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-stone-800 text-2xl tracking-tight">{{ $menu->harga_formatted }}</span>
                                <span class="text-xs font-bold bg-green-50 text-green-700 px-3 py-1.5 rounded-full">Tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- GALLERY PREVIEW SECTION : CLEAN LINES --}}
@if($galleries->count() > 0)
<section class="py-24 bg-white border-y border-stone-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-800 font-bold tracking-widest uppercase text-xs mb-2 block">Galeri Visual</span>
            <h2 class="font-display text-4xl md:text-5xl font-bold text-stone-800">Ruang & Waktu</h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
            @foreach($galleries->take(6) as $gallery)
                <div class="relative group rounded-3xl overflow-hidden aspect-square bg-stone-50 shadow-sm cursor-pointer border border-stone-100">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}"
                         alt="{{ $gallery->deskripsi ?? 'Galeri Warkop Samba' }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    
                    {{-- Soft transparent overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                        @if($gallery->deskripsi)
                            <p class="text-white text-sm font-medium translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                {{ $gallery->deskripsi }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('gallery') }}" class="inline-flex items-center justify-center px-8 py-3.5 bg-white text-stone-800 font-bold rounded-full hover:bg-stone-50 transition-colors border border-stone-200 shadow-sm">
                Lihat Seluruh Sudut Ruangan
            </a>
        </div>
    </div>
</section>
@endif

{{-- CTA SECTION : LATTE CREAM BANNER --}}
<section class="py-20 bg-stone-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Warna background krem latte yang manis --}}
        <div class="bg-[#F6F3EC] border border-[#EBE3D5] rounded-[3rem] p-10 md:p-16 text-center relative overflow-hidden shadow-sm">
            
            <div class="relative z-10">
                <h2 class="font-display text-4xl md:text-5xl font-bold text-stone-800 mb-6">Siap Menikmati Waktu?</h2>
                <p class="text-stone-600 text-lg mb-10 max-w-2xl mx-auto leading-relaxed">
                    Tinggalkan rutinitas sejenak. Temukan sudut favoritmu, pesan secangkir kopi, dan nikmati ketenangan ruang kami hari ini.
                </p>
                <a href="{{ route('contact') }}" class="bg-amber-800 text-white text-lg font-bold px-10 py-4 rounded-full hover:bg-amber-900 transition-all duration-300 inline-block shadow-md hover:shadow-lg hover:-translate-y-1">
                    Hubungi Kami Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

@endsection