@extends('layouts.dashboard')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu Baru')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-5">
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-samba-dark mb-1.5">Nama Menu *</label>
                    <input type="text" name="nama_menu" value="{{ old('nama_menu') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee
                                  focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none text-sm">
                    @error('nama_menu')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-samba-dark mb-1.5">Kategori *</label>
                    <select name="kategori" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee
                                   focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none text-sm bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-samba-dark mb-1.5">Harga (Rp) *</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="0" step="500" required
                           placeholder="10000"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee
                                  focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none text-sm">
                    @error('harga')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-samba-dark mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee
                                 focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none text-sm resize-none"
                          >{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-samba-dark mb-1.5">Foto Menu (Opsional)</label>
                {{-- PERUBAHAN DISINI: name="image_path" diubah menjadi name="image" --}}
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full
                              file:border-0 file:text-sm file:font-semibold file:bg-samba-cream file:text-samba-coffee
                              hover:file:bg-samba-latte cursor-pointer">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP. Maks 2MB.</p>
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 mt-4">
                {{-- Menggunakan input hidden agar nilai '0' tetap terkirim jika checkbox tidak dicentang --}}
                <input type="hidden" name="is_available" value="0">
                <input type="checkbox" name="is_available" id="is_available" value="1"
                       {{ old('is_available', '1') == '1' ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-samba-coffee focus:ring-samba-coffee">
                <label for="is_available" class="text-sm font-semibold text-samba-dark">Menu tersedia</label>
                @error('is_available')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 pt-6 mt-6 border-t border-gray-100">
                <button type="submit" class="btn-primary px-8 py-2.5">Simpan Menu</button>
                <a href="{{ route('admin.menus.index') }}"
                   class="px-8 py-2.5 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection