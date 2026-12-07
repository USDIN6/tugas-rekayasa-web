<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\Order;
use App\Models\Pesan;

class DashboardController extends Controller
{
    /**
     * Ringkasan jumlah data + menu pengelolaan sistem.
     */
    public function index()
    {
        $ringkasan = [
            ['label' => 'Layanan',  'jumlah' => Layanan::count(), 'icon' => 'wrench',  'route' => 'admin.layanan.index'],
            ['label' => 'Order',    'jumlah' => Order::count(),   'icon' => 'clipboard-list', 'route' => 'admin.order.index'],
            ['label' => 'Artikel',  'jumlah' => Artikel::count(), 'icon' => 'newspaper', 'route' => 'admin.artikel.index'],
            ['label' => 'Galeri',   'jumlah' => Galeri::count(),  'icon' => 'images',  'route' => 'admin.galeri.index'],
            ['label' => 'Pesan',    'jumlah' => Pesan::count(),   'icon' => 'mail',    'route' => 'admin.pesan.index'],
        ];

        $pesanBaru = Pesan::where('status', 'baru')->count();
        $orderBaru = Order::where('status', 'menunggu')->count();
        $orderTerbaru = Order::with('layanan')->latest()->take(5)->get();
        $pesanTerbaru = Pesan::latest()->take(5)->get();
        $artikelTerbaru = Artikel::latest()->take(5)->get();

        return view('admin.dashboard', compact('ringkasan', 'pesanBaru', 'orderBaru', 'orderTerbaru', 'pesanTerbaru', 'artikelTerbaru'));
    }
}
