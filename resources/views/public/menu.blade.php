@extends('layouts.app')

@section('title', 'Menu')
@section('description', 'Daftar lengkap menu makanan dan minuman Warkop Samba.')

@section('content')

{{-- MENGAMBIL DATA LANGSUNG DARI DATABASE --}}
@php
    $daftarKategori = \App\Models\Menu::KATEGORI_LIST;
    
    // Tarik semua data menu dari database, diurutkan berdasarkan abjad
    $menus = \App\Models\Menu::orderBy('nama_menu')->get();
    
    // Mengelompokkan semua menu berdasarkan kategorinya
    $menusByCategory = $menus->groupBy('kategori');
@endphp

{{-- HERO SECTION : CLEAN & BRIGHT --}}
<section class="relative bg-stone-900 py-28 text-center overflow-hidden">
    <div class="absolute inset-0">
        {{-- Gambar banner diredupkan agar lebih nyaman dipandang --}}
        <img src="{{ asset('img/bannermenu.jpg') }}" alt="Background Menu Warkop" 
             class="w-full h-full object-cover brightness-75 contrast-110">
    </div>
    
    {{-- Overlay gelap untuk meredam cahaya gambar --}}
    <div class="absolute inset-0 bg-black/40"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4">
        <span class="inline-block px-5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white font-bold text-sm tracking-widest uppercase mb-6 shadow-sm">
            Warkop Samba
        </span>
        <h1 class="font-display text-5xl md:text-6xl font-bold text-white mb-6 tracking-tight drop-shadow-md">
            Eksplorasi Rasa
        </h1>
        <p class="text-stone-200 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-md">
            Dari kopi hitam pekat hingga cemilan gurih. Pilihan tepat untuk menemani waktu nongkrong santaimu.
        </p>
    </div>
</section>

{{-- FILTER KATEGORI --}}
<section class="bg-white/80 backdrop-blur-md py-6 sticky top-16 z-40 shadow-sm border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-3 overflow-x-auto pb-2 pt-1 scrollbar-none items-center">
            <button onclick="filterMenu('all')"
                    class="kategori-btn active flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold tracking-wide shadow-md
                           bg-amber-800 text-white border border-amber-800 transition-all duration-300 transform hover:-translate-y-0.5" data-kategori="all">
                ✨ Semua Menu
            </button>
            
            @foreach($daftarKategori as $kat)
                @if($menusByCategory->has($kat) && $menusByCategory[$kat]->count() > 0)
                    <button onclick="filterMenu('{{ Str::slug($kat) }}')"
                            class="kategori-btn flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold tracking-wide shadow-sm
                                   bg-stone-50 text-stone-600 border border-stone-200 hover:bg-stone-100 hover:text-stone-900 hover:border-stone-300
                                   transition-all duration-300 transform hover:-translate-y-0.5"
                            data-kategori="{{ Str::slug($kat) }}">
                        {{ $kat }}
                    </button>
                @endif
            @endforeach
        </div>
    </div>
</section>

{{-- MENU ITEMS --}}
<section class="py-16 bg-stone-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @foreach($daftarKategori as $kat)
            @if($menusByCategory->has($kat) && $menusByCategory[$kat]->count() > 0)
                <div class="menu-section mb-20" data-kategori="{{ Str::slug($kat) }}">
                    
                    {{-- Judul Kategori --}}
                    <div class="flex items-center gap-5 mb-10">
                        <h2 class="font-display text-3xl md:text-4xl font-bold text-stone-800">{{ $kat }}</h2>
                        <span class="bg-white text-stone-500 border border-stone-200 text-sm font-bold px-4 py-1.5 rounded-full shadow-sm">
                            {{ $menusByCategory[$kat]->count() }} Varian
                        </span>
                        <div class="flex-1 h-px bg-gradient-to-r from-stone-200 to-transparent"></div>
                    </div>

                    {{-- Grid Menu --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach($menusByCategory[$kat] as $menu)
                            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-[0_8px_30px_-10px_rgba(0,0,0,0.1)] transition-all duration-300 transform hover:-translate-y-1 border border-stone-100 flex flex-col group relative">
                                
                                {{-- Label Status --}}
                                <div class="absolute top-4 left-4 z-20">
                                    @if($menu->is_available)
                                        <span class="bg-white/95 backdrop-blur-sm border border-stone-100 text-green-700 px-3 py-1.5 rounded-full text-xs font-bold tracking-wide shadow-sm flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Tersedia
                                        </span>
                                    @else
                                        <span class="bg-white/95 backdrop-blur-sm border border-stone-100 text-red-600 px-3 py-1.5 rounded-full text-xs font-bold tracking-wide shadow-sm flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span> Habis
                                        </span>
                                    @endif
                                </div>

                                {{-- Gambar Menu --}}
                                <div class="h-48 bg-stone-100 flex items-center justify-center overflow-hidden relative">
                                    @if($menu->image_path)
                                        <img src="{{ asset('storage/' . $menu->image_path) }}"
                                             alt="{{ $menu->nama_menu }}"
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                    @else
                                        @php
                                            $icons = ['Light Meals'=>'🍜','Big Meals'=>'🍛','Aneka Roti Bakar'=>'🍞','Aneka Cemilan'=>'🍟','Aneka Pisang'=>'🍌','Series Kopi'=>'☕','Series Segar'=>'🧋', 'Series Susu'=>'🥛', 'Series Teh'=>'🍵', 'Series Energy'=>'⚡'];
                                        @endphp
                                        <div class="w-full h-full flex items-center justify-center bg-stone-50 group-hover:bg-stone-100 transition-colors duration-500">
                                            <span class="text-7xl opacity-40 group-hover:scale-110 transition-transform duration-500 drop-shadow-sm">{{ $icons[$kat] ?? '🍽️' }}</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent"></div>
                                </div>

                                {{-- Konten Menu --}}
                                <div class="p-6 flex flex-col flex-grow">
                                    <h3 class="font-display font-bold text-stone-800 text-xl leading-tight mb-2 group-hover:text-amber-800 transition-colors">{{ $menu->nama_menu }}</h3>
                                    
                                    @if($menu->deskripsi)
                                        <p class="text-stone-500 text-sm leading-relaxed line-clamp-2 mb-4">
                                            {{ $menu->deskripsi }}
                                        </p>
                                    @else
                                        <div class="h-4 mb-4"></div>
                                    @endif
                                    
                                    <div class="mt-auto pt-4 border-t border-dashed border-stone-200">
                                        <div class="flex items-center">
                                            <div class="flex flex-col">
                                                <span class="text-xs text-stone-400 font-medium uppercase tracking-wider mb-0.5">Harga</span>
                                                <span class="font-bold text-stone-800 text-2xl tracking-tight">{{ $menu->harga_formatted }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>

@endsection

@push('scripts')
<script>
function filterMenu(kategori) {
    document.querySelectorAll('.kategori-btn').forEach(btn => {
        if (btn.dataset.kategori === kategori) {
            btn.classList.add('bg-amber-800', 'text-white', 'shadow-md', 'border-amber-800');
            btn.classList.remove('bg-stone-50', 'text-stone-600', 'border-stone-200', 'hover:bg-stone-100', 'hover:text-stone-900', 'hover:border-stone-300');
        } else {
            btn.classList.remove('bg-amber-800', 'text-white', 'shadow-md', 'border-amber-800');
            btn.classList.add('bg-stone-50', 'text-stone-600', 'border-stone-200', 'hover:bg-stone-100', 'hover:text-stone-900', 'hover:border-stone-300');
        }
    });

    document.querySelectorAll('.menu-section').forEach(section => {
        if (kategori === 'all' || section.dataset.kategori === kategori) {
            section.style.display = 'block';
            section.style.opacity = '0';
            section.style.transform = 'translateY(10px)';
            setTimeout(() => {
                section.style.transition = 'all 0.4s ease-out';
                section.style.opacity = '1';
                section.style.transform = 'translateY(0)';
            }, 50);
        } else {
            section.style.display = 'none';
        }
    });
}
</script>
@endpush