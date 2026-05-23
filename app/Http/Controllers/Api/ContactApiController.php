<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactApiController extends Controller
{
    // POST /api/contact — Public
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'pesan' => ['required', 'string', 'max:2000'],
        ]);

        $contact = Contact::create($validated);

        return response()->json([
            'message' => 'Pesan berhasil dikirim. Terima kasih sudah menghubungi kami!',
            'data'    => $contact->only('id', 'nama', 'email', 'created_at'),
        ], 201);
    }
}