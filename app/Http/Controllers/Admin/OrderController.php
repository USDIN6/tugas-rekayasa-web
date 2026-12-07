<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Daftar order (bisa difilter per status).
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Order::with('layanan')->latest();

        if (in_array($status, Order::STATUS, true) && $status !== '') {
            $query->where('status', $status);
        }

        $data = $query->paginate(15)->withQueryString();
        $jumlahPerStatus = Order::selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.order.index', compact('data', 'status', 'jumlahPerStatus'));
    }

    /**
     * Form tambah order (input manual oleh admin, mis. order datang via telepon).
     */
    public function create()
    {
        $layanan = Layanan::orderBy('nama')->get();

        return view('admin.order.create', compact('layanan'));
    }

    /**
     * Simpan order baru dari admin.
     */
    public function store(Request $request)
    {
        $validated = $this->validasiForm($request);

        $layanan = Layanan::findOrFail($validated['layanan_id']);

        Order::create([
            ...$validated,
            'kode'   => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'harga'  => $layanan->harga,
            'status' => $validated['status'] ?? 'menunggu',
        ]);

        return redirect()->route('admin.order.index')->with('sukses', 'Order berhasil dibuat.');
    }

    /**
     * Detail order.
     */
    public function show(Order $order)
    {
        $order->load('layanan');

        return view('admin.order.show', compact('order'));
    }

    /**
     * Form edit order.
     */
    public function edit(Order $order)
    {
        $layanan = Layanan::orderBy('nama')->get();

        return view('admin.order.edit', compact('order', 'layanan'));
    }

    /**
     * Update order. Harga ikut menyesuaikan bila layanannya diganti.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $this->validasiForm($request);

        $layanan = Layanan::findOrFail($validated['layanan_id']);

        $data = [...$validated, 'harga' => $layanan->harga];

        // Bila status berubah menjadi selesai, catat tanggal selesainya
        if ($validated['status'] === 'selesai' && $order->status !== 'selesai') {
            $data['tanggal_selesai'] = now();
        } elseif ($validated['status'] !== 'selesai') {
            $data['tanggal_selesai'] = null;
        }

        $order->update($data);

        return redirect()->route('admin.order.show', $order)->with('sukses', 'Order berhasil diperbarui.');
    }

    /**
     * Ubah status order cepat dari halaman daftar/detail.
     * Order yang selesai otomatis tercatat di laporan transaksi.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::STATUS)],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status harus menunggu, diproses, selesai, atau dibatalkan.',
        ]);

        $order->status = $validated['status'];
        $order->tanggal_selesai = $validated['status'] === 'selesai' ? now() : null;
        $order->save();

        return back()->with('sukses', 'Status order ' . $order->kode . ' diperbarui menjadi ' . $order->status_label . '.');
    }

    /**
     * Hapus order.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('admin.order.index')->with('sukses', 'Order ' . $order->kode . ' berhasil dihapus.');
    }

    /**
     * Aturan validasi bersama untuk create & update.
     */
    private function validasiForm(Request $request): array
    {
        return $request->validate([
            'nama_pelanggan' => ['required', 'string', 'min:2', 'max:100'],
            'email'          => ['required', 'email', 'max:150'],
            'telepon'        => ['required', 'string', 'min:8', 'max:30'],
            'perangkat'      => ['required', 'string', 'min:2', 'max:100'],
            'keluhan'        => ['nullable', 'string', 'max:2000'],
            'layanan_id'     => ['required', 'exists:layanans,id'],
            'status'         => ['required', 'in:' . implode(',', Order::STATUS)],
            'catatan_admin'  => ['nullable', 'string', 'max:2000'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'telepon.required'        => 'No. telepon wajib diisi.',
            'perangkat.required'      => 'Perangkat wajib diisi.',
            'layanan_id.required'     => 'Layanan wajib dipilih.',
            'status.required'         => 'Status wajib dipilih.',
            'status.in'               => 'Status tidak valid.',
        ]);
    }
}
