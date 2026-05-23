<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'images'          => ['required', 'array', 'min:1', 'max:10'],
            'images.*'        => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // max 5MB
            'deskripsi'       => ['nullable', 'string', 'max:255'],
        ]);

        $uploaded = 0;

        foreach ($request->file('images') as $image) {
            // Simpan ke storage/app/public/galleries/
            $path = $image->store('galleries', 'public');

            Gallery::create([
                'image_path' => $path,
                'deskripsi'  => $request->input('deskripsi'),
            ]);

            $uploaded++;
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', $uploaded . ' foto berhasil diunggah ke galeri!');
    }

    public function destroy(Gallery $gallery)
    {
        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}