@extends('layouts.dashboard')

@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')
@section('page-subtitle', 'Tambah, edit, dan hapus item menu Warkop Samba')

@section('content')

<div class="flex justify-end mb-6">
    <a href="{{ route('admin.menus.create') }}" class="btn-primary inline-flex items-center gap-2">
        <span>+</span> Tambah Menu
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">#</th>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">Nama Menu</th>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">Kategori</th>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">Harga</th>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">Status</th>
                <th class="text-left px-6 py-4 text-gray-500 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($menus as $menu)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-400">{{ $menus->firstItem() + $loop->index }}</td>
                    <td class="px-6 py-4">
                        <span class="font-semibold text-samba-dark">{{ $menu->nama_menu }}</span>
                        @if($menu->deskripsi)
                            <p class="text-gray-400 text-xs mt-0.5 truncate max-w-48">{{ $menu->deskripsi }}</p>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-samba-cream text-samba-coffee text-xs font-semibold px-2 py-1 rounded-full">
                            {{ $menu->kategori }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-semibold text-samba-coffee">{{ $menu->harga_formatted }}</td>
                    <td class="px-6 py-4">
                        @if($menu->is_available)
                            <span class="text-green-600 bg-green-50 text-xs font-semibold px-2 py-1 rounded-full">✓ Tersedia</span>
                        @else
                            <span class="text-red-500 bg-red-50 text-xs font-semibold px-2 py-1 rounded-full">✗ Habis</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.menus.edit', $menu) }}"
                               class="text-samba-coffee hover:underline font-semibold text-xs">Edit</a>
                            <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                  onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline font-semibold text-xs">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        Belum ada menu. <a href="{{ route('admin.menus.create') }}" class="text-samba-coffee font-semibold">Tambahkan sekarang</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($menus->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $menus->links() }}
        </div>
    @endif
</div>

@endsection