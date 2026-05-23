@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

{{-- HERO SECTION DENGAN BANNER MAKSIMAL --}}
<section class="relative bg-samba-brown py-32 md:py-40 text-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('img/bannerkontak.jpg') }}" 
             alt="Suasana Konten Warkop Samba" 
             class="w-full h-full object-cover object-bottom opacity-60 filter brightness-75">
    </div>
    
    <div class="absolute inset-0 bg-stone-950/40 backdrop-blur-[0.5px]"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-stone-950/60 via-transparent to-stone-950/40"></div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4 pt-4">
        <h1 class="font-display text-4xl md:text-5xl font-bold text-white mb-3 tracking-tight drop-shadow-[0_4px_4px_rgba(0,0,0,0.8)]">
            Hubungi Kami
        </h1>
        <p class="text-stone-200 text-base md:text-lg font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-[0_2px_2px_rgba(0,0,0,0.8)]">
            Ada pertanyaan? Mau pesan tempat? Ngobrol aja langsung!
        </p>
    </div>
</section>

{{-- SECTION KONTEN UTAMA --}}
<section class="py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            {{-- INFO KONTAK --}}
            <div>
                <h2 class="font-display text-3xl font-bold text-samba-dark mb-6">Info Warkop</h2>

                <div class="space-y-5">
                    {{-- Detail Lokasi --}}
                    <div class="flex gap-4 p-5 bg-white rounded-2xl shadow-sm border border-samba-cream">
                        <span class="text-3xl">📍</span>
                        <div>
                            <h3 class="font-bold text-samba-dark">Lokasi</h3>
                            <p class="text-samba-brown text-sm mt-1">
                                <strong>Warkop Samba</strong><br>
                                Jl. Raya H. Usa, Cibentang, Kec. Ciseeng,<br>
                                Kabupaten Bogor, Jawa Barat 16120
                            </p>
                        </div>
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="flex gap-4 p-5 bg-white rounded-2xl shadow-sm border border-samba-cream">
                        <span class="text-3xl">🕐</span>
                        <div>
                            <h3 class="font-bold text-samba-dark">Jam Operasional</h3>
                            <p class="text-samba-brown text-sm mt-1">Setiap Hari</p>
                            <p class="text-samba-yellow font-bold text-xl">11:00 – 02:00 WIB</p>
                        </div>
                    </div>

                    {{-- Media Sosial & Chat --}}
                    <div class="flex gap-4 p-5 bg-white rounded-2xl shadow-sm border border-samba-cream">
                        <span class="text-3xl">📱</span>
                        <div>
                            <h3 class="font-bold text-samba-dark">Media Sosial & Chat</h3>
                            <div class="flex flex-wrap gap-4 mt-3">
                                <a href="https://instagram.com/warkop.samba" target="_blank" class="flex items-center gap-2.5 px-4 py-2.5 bg-pink-50 text-pink-600 hover:bg-pink-100 rounded-full font-semibold text-sm transition-colors group">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                    <span>@warkop.samba</span>
                                </a>
                                
                                <a href="https://wa.me/6285213809279" target="_blank" class="flex items-center gap-2.5 px-4 py-2.5 bg-green-50 text-green-600 hover:bg-green-100 rounded-full font-semibold text-sm transition-colors group">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                    </svg>
                                    <span>WhatsApp Kami</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Google Maps Embed --}}
                <div class="mt-6 rounded-2xl overflow-hidden h-64 bg-samba-cream shadow-sm border border-samba-latte">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!4v1779343191572!6m8!1m7!1sSkN5XzVj94oN05844gGtHQ!2m2!1d-6.449003940183073!2d106.6786249426664!3f140.93!4f-9.170000000000002!5f0.7820865974627469"
                        height="100%"
                        width="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            {{-- FORM KONTAK (Semua bisa melihat dan mengetik) --}}
            <div>
                <h2 class="font-display text-3xl font-bold text-samba-dark mb-6">Kirim Pesan</h2>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-6">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Input Nama (Otomatis terisi jika sudah login, jika belum bisa diketik manual) --}}
                    <div>
                        <label class="block text-sm font-semibold text-samba-dark mb-1.5" for="nama">
                            Nama Lengkap *
                        </label>
                        <input type="text" id="nama" name="nama"
                               value="{{ auth()->check() ? auth()->user()->name : old('nama') }}"
                               placeholder="Nama kamu..."
                               required
                               class="w-full px-4 py-3 rounded-xl border border-samba-latte focus:border-samba-coffee
                                      focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none
                                      bg-white text-samba-dark placeholder-samba-latte transition-colors
                                      @error('nama') border-red-400 @enderror">
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Email --}}
                    <div>
                        <label class="block text-sm font-semibold text-samba-dark mb-1.5" for="email">
                            Email *
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                               placeholder="email@kamu.com"
                               required
                               class="w-full px-4 py-3 rounded-xl border border-samba-latte focus:border-samba-coffee
                                      focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none
                                      bg-white text-samba-dark placeholder-samba-latte transition-colors
                                      @error('email') border-red-400 @enderror">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Input Pesan --}}
                    <div>
                        <label class="block text-sm font-semibold text-samba-dark mb-1.5" for="pesan">
                            Pesan *
                        </label>
                        <textarea id="pesan" name="pesan" rows="5" required
                                  placeholder="Tulis pesanmu di sini..."
                                  class="w-full px-4 py-3 rounded-xl border border-samba-latte focus:border-samba-coffee
                                         focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none
                                         bg-white text-samba-dark placeholder-samba-latte transition-colors resize-none
                                         @error('pesan') border-red-400 @enderror">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn-primary w-full py-3 text-base">
                        Kirim Pesan ☕
                    </button>
                </form>

            </div>
        </div>
    </div>
</section>

@endsection