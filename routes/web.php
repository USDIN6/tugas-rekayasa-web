<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Fuadi Tech Care
|--------------------------------------------------------------------------
*/

// ══════════════════════════ FRONTEND PUBLIK ══════════════════════════

// 1. Beranda — 6 layanan unggulan + artikel terbaru dari database
Route::get('/', function () {
    $unggulan = \App\Models\Layanan::inRandomOrder()->take(6)->get();
    $artikelTerbaru = \App\Models\Artikel::terpublikasi()->take(3)->get();

    return view('beranda', compact('unggulan', 'artikelTerbaru'));
})->name('beranda');

// 2. Layanan — daftar lengkap + filter kategori + pencarian (dari database)
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');

// 3. Galeri — kini dari database
Route::get('/galeri', function () {
    $galeri = \App\Models\Galeri::orderBy('kategori')->orderBy('judul')->get();

    return view('galeri', compact('galeri'));
})->name('galeri');

// 4. Kontak — tampilkan halaman + terima kiriman form
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.kirim');

// 5. Artikel/Berita — daftar + detail
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.detail');

// 6. Order layanan — form publik
Route::get('/order', [OrderController::class, 'index'])->name('order');
Route::post('/order', [OrderController::class, 'store'])->name('order.kirim');

// 7. Gambar — cek folder upload (public/gambar), lalu cadangan gambar bawaan (public/seed/gambar).
//    Di hosting, public/gambar dipetakan ke volume yang bisa ditulis, jadi isinya bisa kosong.
Route::get('/gambar/{path}', function (string $path) {
    $path = str_replace(['..', '\\'], '', $path);

    foreach ([public_path('gambar/' . $path), public_path('seed/gambar/' . $path)] as $file) {
        if (is_file($file)) {
            return response()->file($file);
        }
    }

    abort(404);
})->where('path', '.*')->name('gambar');


// ══════════════════════════ AUTENTIKASI MANUAL ══════════════════════════

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ══════════════════════════ ADMIN (dilindungi middleware) ══════════════════════════

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        // Dashboard — ringkasan jumlah data
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Artikel
        Route::resource('artikel', AdminArtikelController::class);

        // CRUD Layanan/Produk
        Route::resource('layanan', AdminLayananController::class);

        // CRUD Galeri
        Route::resource('galeri', AdminGaleriController::class);

        // Profil perusahaan (data tunggal)
        Route::get('profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');

        // Pesan kontak
        Route::get('pesan', [PesanController::class, 'index'])->name('pesan.index');
        Route::get('pesan/{pesan}', [PesanController::class, 'show'])->name('pesan.show');
        Route::patch('pesan/{pesan}/status', [PesanController::class, 'updateStatus'])->name('pesan.status');
        Route::delete('pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');

        // Order & transaksi
        Route::resource('order', AdminOrderController::class);
        Route::patch('order/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('order.status');

        // Laporan PDF
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('laporan/transaksi-pdf', [LaporanController::class, 'transaksiPdf'])->name('laporan.transaksi-pdf');
    });
