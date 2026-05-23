<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Warkop Samba</title>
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
                Kelola Ruang Nyaman,<br>Sajikan Kopi Nikmat.
            </h2>
        </div>
    </div>

    {{-- BAGIAN KANAN: Form Login --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 relative">
        
        {{-- Tombol Kembali (Pojok Kanan Atas) --}}
        <a href="{{ route('home') }}" class="absolute top-8 right-8 text-sm font-bold text-stone-500 hover:text-amber-800 transition-colors flex items-center gap-2">
            Beranda <span class="text-xl">→</span>
        </a>

        <div class="w-full max-w-md">
            {{-- Header Form --}}
            <div class="mb-10">
                <div class="flex items-center gap-4 mb-6">
                    {{-- WADAH LOGO BULAT (rounded-full) dengan border kuning --}}
                    <div class="w-16 h-16 bg-white rounded-full shadow-sm border-2 border-yellow-400 p-2 flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo Warkop Samba" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="font-display text-2xl font-bold text-stone-900 leading-none mb-1">Warkop Samba</h1>
                    </div>
                </div>
                <h2 class="font-display text-3xl font-bold text-stone-900 mb-2">Selamat Datang</h2>
                <p class="text-stone-500 font-medium">Silakan masukkan email dan kata sandi Anda.</p>
            </div>

            {{-- Pesan Error --}}
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl mb-8 text-sm font-medium flex items-start gap-3">
                    <span class="text-lg">⚠️</span>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            {{-- Formulir --}}
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2" for="email">Alamat Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email anda"
                           required autofocus
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-bold text-stone-700 mb-2" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password"
                           placeholder="••••••••"
                           required
                           class="w-full px-5 py-3.5 rounded-2xl border border-stone-200 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/20 outline-none bg-white text-stone-900 transition-all shadow-sm">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" name="remember"
                               class="w-4 h-4 rounded border-stone-300 text-amber-800 focus:ring-amber-800">
                        <label for="remember" class="text-sm text-stone-600 font-medium">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 mt-2 bg-amber-800 hover:bg-amber-900 text-white font-bold rounded-2xl shadow-lg shadow-amber-800/25 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    Masuk ke Dashboard
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                    </svg>
                </button>
            </form>

            <div class="mt-10 pt-8 border-t border-stone-200 text-center">
                <p class="text-sm text-stone-500">
                    Belum memiliki akun admin?
                    <a href="{{ route('register') }}" class="text-amber-800 font-bold hover:text-amber-900 transition-colors hover:underline">Daftar sekarang</a>
                </p>
            </div>

        </div>
    </div>

</body>
</html>