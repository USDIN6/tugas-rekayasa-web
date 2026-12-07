<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    /**
     * Tampilkan daftar layanan, lengkap dengan pencarian & filter kategori.
     */
    public function index(Request $request)
    {
        $cari     = trim((string) $request->query('cari', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = Layanan::query();

        // Filter pencarian (nama atau deskripsi)
        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $data = $query->orderBy('nama')->get();

        // Data untuk bagian filter & ringkasan
        $kategoriTersedia = Layanan::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $totalSemua = Layanan::count();

        return view('layanan', compact('data', 'kategoriTersedia', 'totalSemua', 'cari', 'kategori'));
    }
}
