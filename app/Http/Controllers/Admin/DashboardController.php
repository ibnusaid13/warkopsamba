<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Menu;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_menu'       => Menu::count(),
            'total_gallery'    => Gallery::count(),
            'total_pesan'      => Contact::count(),
            'pesan_belum_baca' => Contact::where('is_read', false)->count(),
        ];

        $pesanTerbaru = Contact::where('is_read', false)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pesanTerbaru'));
    }
}