<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid, contoh: nama@email.com.',
            'subjek.required' => 'Subjek wajib diisi.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan wajib diisi (minimal 10 karakter).',
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')->with('success', 'Pesan Anda sudah dikirim. Terima kasih, kami akan membalas secepatnya.');
    }
}
