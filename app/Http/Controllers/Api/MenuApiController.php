<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuApiController extends Controller
{
    // GET /api/menus — Public
    public function index(Request $request)
    {
        $query = Menu::where('is_available', true);

        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->orderBy('kategori')->get()->map(function ($menu) {
            return [
                'id'         => $menu->id,
                'nama_menu'  => $menu->nama_menu,
                'kategori'   => $menu->kategori,
                'harga'      => $menu->harga,
                'harga_text' => $menu->harga_formatted,
                'deskripsi'  => $menu->deskripsi,
                'image_url'  => $menu->image_path ? asset('storage/' . $menu->image_path) : null,
            ];
        });

        return response()->json(['data' => $menus]);
    }

    // POST /api/menus — Protected
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu'  => ['required', 'string', 'max:255'],
            'kategori'   => ['required', 'in:' . implode(',', Menu::KATEGORI_LIST)],
            'harga'      => ['required', 'integer', 'min:0'],
            'deskripsi'  => ['nullable', 'string'],
            'image_path' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image_path')) {
            $validated['image_path'] = $request->file('image_path')->store('menus', 'public');
        }

        $menu = Menu::create($validated);

        return response()->json(['message' => 'Menu berhasil ditambahkan.', 'data' => $menu], 201);
    }

    // PUT /api/menus/{id} — Protected
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu'  => ['sometimes', 'string', 'max:255'],
            'kategori'   => ['sometimes', 'in:' . implode(',', Menu::KATEGORI_LIST)],
            'harga'      => ['sometimes', 'integer', 'min:0'],
            'deskripsi'  => ['nullable', 'string'],
            'image_path' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image_path')) {
            if ($menu->image_path) {
                Storage::disk('public')->delete($menu->image_path);
            }
            $validated['image_path'] = $request->file('image_path')->store('menus', 'public');
        }

        $menu->update($validated);

        return response()->json(['message' => 'Menu berhasil diperbarui.', 'data' => $menu]);
    }

    // DELETE /api/menus/{id} — Protected
    public function destroy(Menu $menu)
    {
        if ($menu->image_path) {
            Storage::disk('public')->delete($menu->image_path);
        }
        $menu->delete();

        return response()->json(['message' => 'Menu berhasil dihapus.']);
    }
}