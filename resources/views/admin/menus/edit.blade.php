@extends('layouts.dashboard')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')
@section('page-subtitle', 'Ubah informasi menu Warkop Samba')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.menus.index') }}" class="text-samba-coffee hover:text-samba-brown font-semibold flex items-center gap-2">
        <span>&larr;</span> Kembali ke Daftar Menu
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden max-w-3xl">
    <form action="{{ route('admin.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            {{-- Nama Menu --}}
            <div>
                <label for="nama_menu" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Menu <span class="text-red-500">*</span></label>
                <input type="text" id="nama_menu" name="nama_menu" 
                       value="{{ old('nama_menu', $menu->nama_menu) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none transition-colors @error('nama_menu') border-red-400 @enderror"
                       placeholder="Contoh: Kopi Hitam">
                @error('nama_menu')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kategori --}}
                <div>
                    <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select id="kategori" name="kategori" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none transition-colors bg-white">
                        @php
                            $kategoriList = ['Big Meals', 'Light Meals', 'Aneka Cemilan', 'Aneka Roti Bakar', 'Aneka Pisang', 'Series Kopi', 'Series Susu', 'Series Teh', 'Series Segar', 'Series Energy'];
                        @endphp
                        <option value="" disabled>Pilih Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $menu->kategori) == $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Harga --}}
                <div>
                    <label for="harga" class="block text-sm font-semibold text-gray-700 mb-1.5">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="harga" name="harga" 
                           value="{{ old('harga', $menu->harga) }}" required min="0"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none transition-colors"
                           placeholder="Contoh: 15000">
                    @error('harga')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none transition-colors resize-none"
                          placeholder="Beri penjelasan singkat tentang menu ini...">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Status Ketersediaan --}}
                <div>
                    <label for="is_available" class="block text-sm font-semibold text-gray-700 mb-1.5">Status Ketersediaan</label>
                    <select id="is_available" name="is_available"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none transition-colors bg-white">
                        <option value="1" {{ old('is_available', $menu->is_available) == 1 ? 'selected' : '' }}>Tersedia</option>
                        <option value="0" {{ old('is_available', $menu->is_available) == 0 ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>

                {{-- Upload Gambar (Opsional) --}}
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-1.5">Foto Menu Baru (Opsional)</label>
                    <input type="file" id="image" name="image" accept="image/*"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-samba-cream file:text-samba-coffee hover:file:bg-samba-yellow transition-colors">
                    <p class="text-xs text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah foto.</p>
                    
                    {{-- Tampilkan Foto Lama Jika Ada --}}
                    @if($menu->image_path)
                        <div class="mt-3">
                            <p class="text-xs font-semibold text-gray-600 mb-1">Foto Saat Ini:</p>
                            <img src="{{ asset('storage/' . $menu->image_path) }}" alt="Foto Menu" class="h-20 w-20 object-cover rounded-lg border border-gray-200">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.menus.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-full font-semibold hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 bg-samba-brown text-white rounded-full font-semibold hover:bg-samba-dark transition-colors">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection