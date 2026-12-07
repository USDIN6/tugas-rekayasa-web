<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Tampilkan laporan data layanan di browser.
     */
    public function index()
    {
        $data = Layanan::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.laporan.index', compact('data'));
    }

    /**
     * Export laporan layanan ke PDF (DomPDF).
     */
    public function layananPdf()
    {
        $data = Layanan::orderBy('kategori')->orderBy('nama')->get();

        $pdf = Pdf::loadView('admin.laporan.layanan-pdf', [
            'data'      => $data,
            'dicetak'   => now()->translatedFormat('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-layanan-' . now()->format('Ymd-His') . '.pdf');
    }
}
