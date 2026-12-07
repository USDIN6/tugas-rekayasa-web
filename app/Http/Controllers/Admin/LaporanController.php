<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Laporan transaksi & layanan di browser.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Order::with('layanan')->latest();

        if (in_array($status, Order::STATUS, true) && $status !== '') {
            $query->where('status', $status);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        // Ringkasan transaksi
        $ringkasan = [
            'total'     => Order::count(),
            'menunggu'  => Order::where('status', 'menunggu')->count(),
            'diproses'  => Order::where('status', 'diproses')->count(),
            'selesai'   => Order::where('status', 'selesai')->count(),
            'batal'     => Order::where('status', 'dibatalkan')->count(),
            'omzet'     => (float) Order::where('status', 'selesai')->sum('harga'),
            'potensi'   => (float) Order::whereIn('status', ['menunggu', 'diproses'])->sum('harga'),
        ];

        // Layanan paling banyak di-order
        $perLayanan = Order::selectRaw('layanan_id, count(*) as jumlah_order, sum(harga) as total_nilai')
            ->with('layanan')
            ->groupBy('layanan_id')
            ->orderByDesc('jumlah_order')
            ->get();

        // Katalog layanan (tetap ditampilkan sebagai pelengkap laporan)
        $layanan = Layanan::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.laporan.index', compact('transaksi', 'ringkasan', 'perLayanan', 'layanan', 'status'));
    }

    /**
     * Export laporan transaksi & layanan ke PDF (DomPDF).
     */
    public function transaksiPdf()
    {
        $transaksi = Order::with('layanan')->orderBy('created_at')->get();

        $ringkasan = [
            'total'     => $transaksi->count(),
            'selesai'   => $transaksi->where('status', 'selesai')->count(),
            'aktif'     => $transaksi->whereIn('status', ['menunggu', 'diproses'])->count(),
            'batal'     => $transaksi->where('status', 'dibatalkan')->count(),
            'omzet'     => $transaksi->where('status', 'selesai')->sum('harga'),
        ];

        $perLayanan = $transaksi
            ->groupBy('layanan_id')
            ->map(fn ($grup) => [
                'nama'         => $grup->first()->layanan->nama ?? '(layanan terhapus)',
                'jumlah_order' => $grup->count(),
                'total_nilai'  => $grup->sum('harga'),
            ])
            ->sortByDesc('jumlah_order')
            ->values();

        $layanan = Layanan::orderBy('kategori')->orderBy('nama')->get();

        $pdf = Pdf::loadView('admin.laporan.transaksi-pdf', [
            'transaksi'  => $transaksi,
            'ringkasan'  => $ringkasan,
            'perLayanan' => $perLayanan,
            'layanan'    => $layanan,
            'dicetak'    => now()->translatedFormat('d F Y, H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-transaksi-' . now()->format('Ymd-His') . '.pdf');
    }
}
