<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Warkop Samba</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-stone-50 font-body">

    {{-- BAGIAN KIRI: Gambar Estetik (Sembunyi di layar HP, Muncul di layar Laptop/Desktop) --}}
    <div class="hidden lg:flex lg:w-1/2 relative bg-stone-900 items-center justify-center overflow-hidden">
        {{-- Background Image --}}
        <img src="{{ asset('img/bannermenu.jpg') }}" alt="Suasana Warkop" class="absolute inset-0 w-full h-full object-cover opacity-50 contrast-125 transition-transform duration-1000 hover:scale-105">
        
        {{-- Overlay Gradient --}}
        <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/40 to-transparent"></div>

        {{-- Teks Sambutan Kiri --}}
        <div class="relative z-10 p-16 max-w-2xl text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-amber-800/20 backdrop-blur-md border border-amber-800/30 text-amber-500 font-bold text-xs tracking-widest uppercase mb-6">
                Warkop Samba
            </span>
            <h2 class="font-display text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
                Bergabung Bersama<br>Warkop Samba.
            </h2>
        </div>
    </div>

    {{-- BAGIAN KANAN: Form Register --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 relative min-h-screen">
        
        {{-- Tombol Kembali (Pojok Kanan Atas) --}}
        <a href="{{ route('home') }}" class="absolute top-8 right-8 text-sm font-bold text-stone-500 hover:text-amber-800 transition-colors flex items-center gap-2">
            Beranda <span class="text-xl">→</span>
        </a>

        <div class="w-full max-w-md my-auto">
            {{-- Header Form --}}
            <div class="mb-10">
                <div class="flex items-center gap-4 mb-6">
                    {{-- WADAH LOGO BULAT DENGAN BORDER KUNING --}}
                    <div class="w-16 h-16 bg-white rounded-full shadow-sm border-2 border-yellow-400 p-2 flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo Warkop Samba" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="font-display text-2xl font-bold text-stone-900 leading-none mb-1">Warkop Samba</h1>
                    </div>
                </div>
                <h2 class="font-display text-3xl font-bold text-stone-900 mb-2">Buat Akun Baru</h2>
                <p class="text-stone-500 font-medium">Lengkapi data diri Anda di bawah ini.</p>
            </div>

            {{-- Pesan Error --}}
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-8 text-sm font-medium flex items-start gap-3">
                    <span class="text-lg">⚠️</span>
                    <div>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Formulir --}}
            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Nama Anda..."
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           placeholder="Email"
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password" required
                           placeholder="Minimal 8 karakter"
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                           placeholder="Ulangi kata sandi"
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <button type="submit" class="w-full py-4 mt-4 bg-amber-800 hover:bg-amber-900 text-white font-bold rounded-2xl shadow-lg shadow-amber-800/25 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    Daftar Sekarang
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </form>

            {{-- Footer Tautan --}}
            <div class="mt-10 pt-8 border-t border-stone-200 text-center">
                <p class="text-sm text-stone-500">
                    Sudah memiliki akun admin?
                    <a href="{{ route('login') }}" class="text-amber-800 font-bold hover:text-amber-900 transition-colors hover:underline">Masuk di sini</a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>