<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        // Menampilkan data dengan pagination (15 item per halaman)
        $menus = Menu::orderBy('kategori')->orderBy('nama_menu')->paginate(15);
        return view('admin.menus.index', compact('menus'));
    }

    public function create()
    {
        // Mengambil daftar kategori dari Model Menu
        $kategoriList = Menu::KATEGORI_LIST;
        return view('admin.menus.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu'    => ['required', 'string', 'max:255'],
            'kategori'     => ['required', 'in:' . implode(',', Menu::KATEGORI_LIST)],
            'harga'        => ['required', 'integer', 'min:0'],
            'deskripsi'    => ['nullable', 'string', 'max:500'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // Diubah ke 'image' sesuai nama input form
            'is_available' => ['required', 'boolean'],
        ]);

        // Upload gambar menu (opsional) jika ada
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('menus', 'public');
        }

        // Hapus key 'image' dari array karena nama kolom di database adalah 'image_path'
        unset($validated['image']);

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $validated['nama_menu'] . '" berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $kategoriList = Menu::KATEGORI_LIST;
        return view('admin.menus.edit', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu'    => ['required', 'string', 'max:255'],
            'kategori'     => ['required', 'in:' . implode(',', Menu::KATEGORI_LIST)],
            'harga'        => ['required', 'integer', 'min:0'],
            'deskripsi'    => ['nullable', 'string', 'max:500'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // Diubah ke 'image'
            'is_available' => ['required', 'boolean'],
        ]);

        // Ganti gambar jika ada upload baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika sebelumnya sudah ada foto
            if ($menu->image_path) {
                Storage::disk('public')->delete($menu->image_path);
            }
            // Simpan foto baru
            $validated['image_path'] = $request->file('image')->store('menus', 'public');
        }

        unset($validated['image']);

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $menu->nama_menu . '" berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        // Hapus gambar dari storage server secara fisik agar tidak menumpuk
        if ($menu->image_path) {
            Storage::disk('public')->delete($menu->image_path);
        }

        $namaMenu = $menu->nama_menu;
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu "' . $namaMenu . '" berhasil dihapus.');
    }
}