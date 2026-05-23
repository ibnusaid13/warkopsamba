<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warkop Samba') | Tempat Nongkrong Asik</title>
    <meta name="description" content="@yield('description', 'Warkop Samba – tempat nongkrong asik, kopi enak, dan suasana hangat untuk mahasiswa.')">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-body bg-samba-warm text-samba-dark antialiased">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-samba-brown shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- LOGO PLACEHOLDER --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    {{-- ⬇️ Ganti src dengan path logo asli Warkop Samba --}}
                    <img src="/img/logo.png"
                         alt="Logo Warkop Samba"
                         class="h-10 w-10 rounded-full object-cover border-2 border-samba-yellow
                                group-hover:scale-105 transition-transform duration-200"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    {{-- Fallback jika logo belum ada --}}
                    <div class="hidden h-10 w-10 rounded-full bg-samba-yellow items-center justify-center
                                border-2 border-samba-latte text-samba-dark font-display font-bold text-lg">
                        WS
                    </div>
                    <span class="font-display font-bold text-white text-xl tracking-wide">
                        Warkop Samba
                    </span>
                </a>

                {{-- MENU DESKTOP --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}"
                       class="text-samba-cream hover:text-samba-yellow transition-colors font-medium
                              {{ request()->routeIs('home') ? 'text-samba-yellow border-b-2 border-samba-yellow' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('menu') }}"
                       class="text-samba-cream hover:text-samba-yellow transition-colors font-medium
                              {{ request()->routeIs('menu') ? 'text-samba-yellow border-b-2 border-samba-yellow' : '' }}">
                        Menu
                    </a>
                    <a href="{{ route('gallery') }}"
                       class="text-samba-cream hover:text-samba-yellow transition-colors font-medium
                              {{ request()->routeIs('gallery') ? 'text-samba-yellow border-b-2 border-samba-yellow' : '' }}">
                        Galeri
                    </a>
                    <a href="{{ route('contact') }}"
                       class="text-samba-cream hover:text-samba-yellow transition-colors font-medium
                              {{ request()->routeIs('contact') ? 'text-samba-yellow border-b-2 border-samba-yellow' : '' }}">
                        Kontak
                    </a>

                    @auth
                        <a href="{{ route('admin.dashboard') }}"
                           class="btn-secondary text-sm px-4 py-1.5">
                            Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-samba-cream hover:text-red-300 transition-colors text-sm">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary text-sm px-4 py-1.5">
                            Masuk
                        </a>
                    @endauth
                </div>

                {{-- HAMBURGER MOBILE --}}
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div id="mobile-menu" class="hidden md:hidden bg-samba-dark px-4 pb-4">
            <a href="{{ route('home') }}" class="block py-2 text-samba-cream hover:text-samba-yellow">Home</a>
            <a href="{{ route('menu') }}" class="block py-2 text-samba-cream hover:text-samba-yellow">Menu</a>
            <a href="{{ route('gallery') }}" class="block py-2 text-samba-cream hover:text-samba-yellow">Galeri</a>
            <a href="{{ route('contact') }}" class="block py-2 text-samba-cream hover:text-samba-yellow">Kontak</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block py-2 text-samba-yellow font-semibold">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-samba-yellow font-semibold">Masuk</a>
            @endauth
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if (session('success'))
        <div class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg
                    flex items-center gap-2 max-w-sm" id="flash-success">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg
                    flex items-center gap-2 max-w-sm" id="flash-error">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-samba-dark text-samba-cream mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="font-display text-xl font-bold text-samba-yellow mb-3">Warkop Samba</h3>
                    <p class="text-sm text-samba-latte leading-relaxed">
                        Tempat nongkrong asik dengan suasana hangat, kopi enak, dan harga mahasiswa.
                        Terbuka setiap hari dari sore hingga dini hari.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Jam Operasional</h4>
                    <p class="text-samba-latte text-sm">Setiap Hari</p>
                    <p class="text-samba-yellow font-semibold text-lg">11:00 – 02:00 WIB</p>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3">Ikuti Kami</h4>
                    <div class="flex gap-4">
                        <a href="https://instagram.com/warkop.samba" class="text-samba-latte hover:text-samba-yellow transition-colors">Instagram</a>
                        <a href="https://wa.me/6287776347658" class="text-samba-latte hover:text-samba-yellow transition-colors">WhatsApp</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-samba-brown mt-8 pt-6 text-center text-sm text-samba-latte">
                © {{ date('Y') }} Warkop Samba. Dibuat dengan ☕ dan semangat.
            </div>
        </div>
    </footer>

    <script>
        // Toggle mobile menu
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Auto-hide flash messages
        setTimeout(() => {
            ['flash-success', 'flash-error'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.style.display = 'none';
            });
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>