@extends('layouts.dashboard')

@section('title', 'Upload Foto Galeri')
@section('page-title', 'Upload Foto Galeri')

@section('content')

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-samba-dark mb-1.5">
                    Foto Galeri * <span class="text-gray-400 font-normal">(bisa pilih lebih dari 1, maks 10)</span>
                </label>
                <div id="drop-zone"
                     class="border-2 border-dashed border-samba-latte rounded-2xl p-8 text-center cursor-pointer
                            hover:border-samba-coffee transition-colors bg-samba-warm"
                     onclick="document.getElementById('images-input').click()">
                    <span class="text-4xl">📸</span>
                    <p class="text-samba-brown font-semibold mt-2">Klik atau drag & drop foto di sini</p>
                    <p class="text-samba-latte text-sm mt-1">JPG, PNG, WebP – Maks 5MB per foto</p>
                    <input type="file" id="images-input" name="images[]"
                           multiple accept="image/jpeg,image/png,image/webp"
                           class="hidden" onchange="previewImages(this)">
                </div>

                {{-- Preview container --}}
                <div id="preview-container" class="grid grid-cols-3 gap-3 mt-3 hidden"></div>

                @error('images')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                @error('images.*')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-samba-dark mb-1.5">
                    Deskripsi / Caption <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <input type="text" name="deskripsi" value="{{ old('deskripsi') }}"
                       placeholder="Contoh: Suasana mabar Sabtu malam..."
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-samba-coffee
                              focus:ring-2 focus:ring-samba-coffee focus:ring-opacity-20 outline-none text-sm">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary px-8 py-2.5">Upload Foto</button>
                <a href="{{ route('admin.galleries.index') }}"
                   class="px-8 py-2.5 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 font-semibold text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImages(input) {
    const container = document.getElementById('preview-container');
    container.innerHTML = '';
    container.classList.remove('hidden');

    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'relative aspect-square rounded-xl overflow-hidden bg-gray-100';
            div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            container.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush