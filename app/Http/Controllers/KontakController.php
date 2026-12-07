<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * Tampilkan halaman kontak (info + form).
     */
    public function index()
    {
        return view('kontak');
    }

    /**
     * Simpan pesan dari form kontak.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'nama'      => ['required', 'string', 'min:2', 'max:100'],
            'email'     => ['required', 'email', 'max:150'],
            'telepon'   => ['nullable', 'string', 'max:30'],
            'perangkat' => ['nullable', 'string', 'max:100'],
            'pesan'     => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            // Pesan error versi Bahasa Indonesia
            'nama.required'      => 'Nama wajib diisi.',
            'nama.min'           => 'Nama minimal 2 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'pesan.required'     => 'Pesan wajib diisi.',
            'pesan.min'          => 'Pesan minimal 10 karakter agar kami paham keluhannya.',
        ]);

        // 2. Simpan ke database
        Pesan::create($validated);

        // 3. Kembali ke halaman kontak dengan notifikasi sukses
        return redirect()
            ->route('kontak')
            ->with('sukses', 'Terima kasih, ' . $validated['nama'] . '! Pesanmu sudah kami terima. Tim kami akan menghubungi kamu lewat WhatsApp atau email.');
    }
}
