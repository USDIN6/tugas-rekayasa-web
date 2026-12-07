<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /**
     * Data galeri awal — memakai foto yang sudah ada di public/gambar/galeri
     * (sebelumnya tertulis hardcoded di view galeri).
     */
    public function run(): void
    {
        $data = [
            ['file' => 'cuci-keyboard',            'kategori' => 'Cleaning',  'judul' => 'Deep Clean Keyboard',      'ket' => 'Membongkar dan membersihkan sela keyboard satu per satu.'],
            ['file' => 'ganti-thermal-paste',      'kategori' => 'Hardware',  'judul' => 'Ganti Thermal Paste',      'ket' => 'Mengganti pasta thermal lama yang sudah mengering.'],
            ['file' => 'upgrade-ssd',              'kategori' => 'Hardware',  'judul' => 'Upgrade SSD',              'ket' => 'Pemasangan SSD NVMe untuk booting lebih cepat.'],
            ['file' => 'instal-ulang-os',          'kategori' => 'Software',  'judul' => 'Instal Ulang Sistem',      'ket' => 'Pemasangan ulang OS beserta driver resmi.'],
            ['file' => 'repair-body-laptop',       'kategori' => 'Hardware',  'judul' => 'Perbaikan Engsel',         'ket' => 'Engsel patah diperkuat dan dirapikan kembali.'],
            ['file' => 'ganti-housing-smartphone', 'kategori' => 'Cleaning',  'judul' => 'Cuci Casing',              'ket' => 'Casing dibersihkan dengan cairan khusus anti gores.'],
            ['file' => 'ganti-baterai-laptop',     'kategori' => 'Hardware',  'judul' => 'Ganti Baterai',            'ket' => 'Penggantian baterai original dengan pengujian siklus.'],
            ['file' => 'recovery-data',            'kategori' => 'Software',  'judul' => 'Recovery Data',            'ket' => 'Menyelamatkan data dari drive yang bermasalah.'],
            ['file' => 'ganti-lcd-smartphone',     'kategori' => 'Hardware',  'judul' => 'Ganti LCD Smartphone',     'ket' => 'Pemasangan LCD baru dengan hasil tanpa celah.'],
            ['file' => 'servis-kipas-heatsink',    'kategori' => 'Cleaning',  'judul' => 'Servis Kipas & Heatsink',  'ket' => 'Membersihkan kipas dan heatsink dari tumpukan debu.'],
            ['file' => 'upgrade-ram',              'kategori' => 'Hardware',  'judul' => 'Upgrade RAM',              'ket' => 'Menambah kapasitas RAM sesuai kebutuhan kerja.'],
            ['file' => 'tune-up-optimasi',         'kategori' => 'Software',  'judul' => 'Tune-up & Optimasi',       'ket' => 'Membersihkan bloatware dan menyetel ulang performa.'],
        ];

        foreach ($data as $item) {
            Galeri::updateOrCreate(
                ['gambar' => 'gambar/galeri/' . $item['file'] . '.jpg'],
                [
                    'judul'      => $item['judul'],
                    'kategori'   => $item['kategori'],
                    'keterangan' => $item['ket'],
                ]
            );
        }
    }
}
