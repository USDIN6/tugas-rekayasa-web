<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    /**
     * Daftar artikel terpublikasi.
     */
    public function index()
    {
        $data = Artikel::terpublikasi()->paginate(9);

        return view('artikel', compact('data'));
    }

    /**
     * Detail satu artikel berdasarkan slug.
     */
    public function show(string $slug)
    {
        $artikel = Artikel::terpublikasi()->where('slug', $slug)->firstOrFail();

        $lainnya = Artikel::terpublikasi()
            ->where('id', '!=', $artikel->id)
            ->take(3)
            ->get();

        return view('artikel-detail', compact('artikel', 'lainnya'));
    }
}
