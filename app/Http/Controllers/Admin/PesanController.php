<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    /**
     * Daftar pesan dari form kontak.
     */
    public function index()
    {
        $data = Pesan::latest()->paginate(15);

        return view('admin.pesan.index', compact('data'));
    }

    /**
     * Detail pesan — otomatis ditandai dibaca.
     */
    public function show(Pesan $pesan)
    {
        if ($pesan->status === 'baru') {
            $pesan->update(['status' => 'dibaca']);
        }

        return view('admin.pesan.show', compact('pesan'));
    }

    /**
     * Ubah status pesan: baru | dibaca | selesai.
     */
    public function updateStatus(Request $request, Pesan $pesan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,dibaca,selesai'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status harus baru, dibaca, atau selesai.',
        ]);

        $pesan->update($validated);

        return back()->with('sukses', 'Status pesan diperbarui.');
    }

    /**
     * Hapus pesan.
     */
    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return redirect()->route('admin.pesan.index')->with('sukses', 'Pesan berhasil dihapus.');
    }
}
