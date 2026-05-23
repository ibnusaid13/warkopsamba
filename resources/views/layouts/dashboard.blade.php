<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Admin Warkop Samba</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-stone-50 font-body text-stone-900">

    <div class="flex h-screen overflow-hidden">

        {{-- SIDEBAR --}}
        <aside class="w-64 bg-stone-900 flex-shrink-0 flex flex-col shadow-xl">
            {{-- Brand / Logo --}}
            <div class="p-6 border-b border-stone-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo Warkop Samba" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="font-display font-bold text-white text-sm">Warkop Samba</div>
                        <div class="text-stone-400 text-xs tracking-wider uppercase">Admin Panel</div>
                    </div>
                </a>
            </div>

            {{-- Admin Info --}}
            <div class="p-4 border-b border-stone-800">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-800 flex items-center justify-center text-white font-bold text-sm">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-white text-sm font-semibold truncate max-w-36">{{ auth()->user()->name }}</div>
                        <div class="text-stone-400 text-xs">Administrator</div>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('admin.dashboard') ? 'bg-amber-800 text-white shadow-lg' : 'text-stone-400 hover:bg-stone-800 hover:text-white' }}">
                    <span class="text-lg">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.menus.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('admin.menus.*') ? 'bg-amber-800 text-white shadow-lg' : 'text-stone-400 hover:bg-stone-800 hover:text-white' }}">
                    <span class="text-lg">🍜</span> Manajemen Menu
                </a>
                <a href="{{ route('admin.galleries.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('admin.galleries.*') ? 'bg-amber-800 text-white shadow-lg' : 'text-stone-400 hover:bg-stone-800 hover:text-white' }}">
                    <span class="text-lg">📷</span> Manajemen Galeri
                </a>
                <a href="{{ route('admin.contacts.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 relative
                          {{ request()->routeIs('admin.contacts.*') ? 'bg-amber-800 text-white shadow-lg' : 'text-stone-400 hover:bg-stone-800 hover:text-white' }}">
                    <span class="text-lg">✉️</span> Pesan Masuk
                    @php $unread = \App\Models\Contact::where('is_read', false)->count(); @endphp
                    @if($unread > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5 min-w-5 text-center">
                            {{ $unread }}
                        </span>
                    @endif
                </a>

                <div class="border-t border-stone-800 my-2"></div>

                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-stone-400 hover:bg-stone-800 hover:text-white transition-all duration-200">
                    <span class="text-lg">🌐</span> Lihat Website
                </a>
            </nav>

            {{-- Logout --}}
            <div class="p-4 border-t border-stone-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium
                                   text-red-400 hover:bg-red-900/30 hover:text-red-300 transition-colors">
                        <span class="text-lg">🚪</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT AREA --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- TOP BAR --}}
            <header class="bg-white border-b border-stone-200 px-8 py-4 flex items-center justify-between">
                <div>
                    <h1 class="font-display text-xl font-bold text-stone-900">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-stone-500 text-sm">@yield('page-subtitle', '')</p>
                </div>
                <div class="text-sm text-stone-400 font-medium">
                    {{ now()->isoFormat('dddd, D MMMM Y') }}
                </div>
            </header>

            {{-- FLASH MESSAGES --}}
            @if(session('success'))
                <div class="mx-8 mt-4 bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-xl flex items-center gap-2">
                    ✅ {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mx-8 mt-4 bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl flex items-center gap-2">
                    ❌ {{ session('error') }}
                </div>
            @endif

            {{-- PAGE CONTENT --}}
            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>