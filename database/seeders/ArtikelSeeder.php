<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    /**
     * Contoh artikel/berita awal tentang layanan perusahaan.
     */
    public function run(): void
    {
        $artikel = [
            [
                'judul'      => '5 Tanda Laptopmu Butuh Deep Clean Segera',
                'kategori'   => 'Tips & Trik',
                'ringkasan'  => 'Laptop panas, kipas berisik, dan performa menurun bisa jadi tandanya debu sudah menumpuk di dalam.',
                'isi'        => "Laptop yang jarang dibersihkan bagian dalamnya lama-lama bermasalah. Berikut lima tanda paling umum:\n\n1. Suhu processor sering di atas 80 derajat Celsius walau dipakai ringan.\n2. Kipas berputar kencang dan berisik hampir setiap saat.\n3. Performa menurun karena thermal throttling.\n4. Keyboard dan lubang angin terlihat kusam karena debu menumpuk.\n5. Laptop mati sendiri saat dipakai berat.\n\nJika dua tanda atau lebih muncul, sebaiknya laptopmu langsung kami periksa. Deep clean rutin setiap 6 sampai 12 bulan membuat perangkat jauh lebih awet.",
                'status'     => 'publikasi',
            ],
            [
                'judul'      => 'Kapan Sebaiknya Ganti Thermal Paste?',
                'kategori'   => 'Tips & Trik',
                'ringkasan'  => 'Thermal paste yang mengering membuat panas processor tidak tersalurkan sempurna ke heatsink.',
                'isi'        => "Thermal paste adalah penghubung panas antara processor dan heatsink. Seiring waktu, kualitasnya menurun.\n\nUmumnya thermal paste perlu diganti setiap 1 sampai 2 tahun, atau lebih cepat untuk laptop yang dipakai harian untuk kerja berat. Setelah penggantian, suhu processor bisa turun 10 sampai 20 derajat Celsius.\n\nDi Fuadi Tech Care, penggantian thermal paste sekaligus pembersihan kipas dan heatsink dikerjakan dengan pasta berkualitas dan disertai garansi.",
                'status'     => 'publikasi',
            ],
            [
                'judul'      => 'Upgrade SSD: Perubahan Paling Terasa untuk Laptop Lama',
                'kategori'   => 'Promo & Info',
                'ringkasan'  => 'Booting hitungan detik dan aplikasi terbuka jauh lebih cepat hanya dengan berpindah ke SSD.',
                'isi'        => "Masih memakai HDD? Inilah penyebab utama laptop terasa lambat.\n\nMengganti HDD dengan SSD NVMe atau SATA membuat waktu booting turun dari menit menjadi detik. Aplikasi berat seperti browser dengan banyak tab juga terasa jauh lebih responsif.\n\nKami menyediakan jasa pemasangan SSD sekaligus pemindahan data lama tanpa perlu instal ulang. Datamu aman, kerjaanmu tidak terganggu.",
                'status'     => 'publikasi',
            ],
        ];

        foreach ($artikel as $item) {
            Artikel::updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['judul'])],
                $item + ['published_at' => now()]
            );
        }
    }
}
