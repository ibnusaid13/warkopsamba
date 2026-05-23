<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Menu;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Halaman Home / About
    public function home()
    {
        $menuHighlights = Menu::where('is_available', true)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $galleries = Gallery::latest()->limit(6)->get();

        return view('public.home', compact('menuHighlights', 'galleries'));
    }

    // Halaman Menu
    public function menu()
    {
        $menus = Menu::where('is_available', true)
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get()
            ->groupBy('kategori');

        $kategoriList = Menu::KATEGORI_LIST;

        return view('public.menu', compact('menus', 'kategoriList'));
    }

    // Halaman Galeri
    public function gallery()
    {
        $galleries = Gallery::latest()->paginate(12);

        return view('public.gallery', compact('galleries'));
    }

    // Halaman Kontak
    public function contact()
    {
        return view('public.contact');
    }

    // Proses Form Kontak
    public function sendContact(Request $request)
    {
        // 1. Cek apakah user sudah login SAAT DIA KLIK TOMBOL KIRIM
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk dapat mengirim pesan.');
        }

        // 2. Jika SUDAH login, validasi inputan formnya
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        // 3. Simpan ke database
        Contact::create($validated);

        // 4. Sukses
        return back()->with('success', 'Pesan kamu sudah kami terima! Kami akan segera membalas. ☕');
    }
}