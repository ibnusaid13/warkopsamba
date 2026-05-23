<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryApiController extends Controller
{
    // GET /api/galleries — Public
    public function index()
    {
        $galleries = Gallery::latest()->get()->map(fn($g) => [
            'id'         => $g->id,
            'image_url'  => asset('storage/' . $g->image_path),
            'deskripsi'  => $g->deskripsi,
            'created_at' => $g->created_at->toDateTimeString(),
        ]);

        return response()->json(['data' => $galleries]);
    }

    // POST /api/galleries — Protected
    public function store(Request $request)
    {
        $request->validate([
            'image'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('image')->store('galleries', 'public');

        $gallery = Gallery::create([
            'image_path' => $path,
            'deskripsi'  => $request->input('deskripsi'),
        ]);

        return response()->json([
            'message' => 'Foto berhasil diunggah.',
            'data'    => [
                'id'        => $gallery->id,
                'image_url' => asset('storage/' . $gallery->image_path),
                'deskripsi' => $gallery->deskripsi,
            ],
        ], 201);
    }

    // DELETE /api/galleries/{id} — Protected
    public function destroy(Gallery $gallery)
    {
        if (Storage::disk('public')->exists($gallery->image_path)) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return response()->json(['message' => 'Foto berhasil dihapus.']);
    }
}