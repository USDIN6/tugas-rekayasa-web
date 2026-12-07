<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Tampilkan halaman form order layanan.
     */
    public function index(Request $request)
    {
        $layanan = Layanan::orderBy('kategori')->orderBy('nama')->get();

        // Pra-pilih layanan bila datang dari tombol "Order" di halaman layanan
        $layananTerpilih = $request->query('layanan');

        return view('order', compact('layanan', 'layananTerpilih'));
    }

    /**
     * Simpan order baru dari form publik.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'min:2', 'max:100'],
            'email'          => ['required', 'email', 'max:150'],
            'telepon'        => ['required', 'string', 'min:8', 'max:30'],
            'perangkat'      => ['required', 'string', 'min:2', 'max:100'],
            'layanan_id'     => ['required', 'exists:layanans,id'],
            'keluhan'        => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama wajib diisi.',
            'nama_pelanggan.min'      => 'Nama minimal 2 karakter.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'telepon.required'        => 'No. WhatsApp / telepon wajib diisi.',
            'telepon.min'             => 'No. telepon minimal 8 digit.',
            'perangkat.required'      => 'Perangkat wajib diisi.',
            'layanan_id.required'     => 'Layanan wajib dipilih.',
            'layanan_id.exists'       => 'Layanan yang dipilih tidak tersedia.',
        ]);

        $layanan = Layanan::findOrFail($validated['layanan_id']);

        $order = Order::create([
            'kode'           => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'nama_pelanggan' => $validated['nama_pelanggan'],
            'email'          => $validated['email'],
            'telepon'        => $validated['telepon'],
            'perangkat'      => $validated['perangkat'],
            'keluhan'        => $validated['keluhan'] ?? null,
            'layanan_id'     => $layanan->id,
            'harga'          => $layanan->harga,   // snapshot harga saat order dibuat
            'status'         => 'menunggu',
        ]);

        return redirect()
            ->route('order')
            ->with('sukses', 'Terima kasih, ' . $validated['nama_pelanggan'] . '! Ordermu sudah kami terima dengan kode ' . $order->kode . '. Tim kami akan menghubungi kamu untuk konfirmasi jadwal.');
    }
}
