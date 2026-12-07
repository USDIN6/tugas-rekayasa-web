<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel dulu supaya tidak menumpuk saat di-seed ulang
        Layanan::truncate();

        $data = [
            // ── Hardware ──────────────────────────────────────────────
            [
                'nama'      => 'Cuci Keyboard',
                'deskripsi' => 'Membersihkan sela-sela keyboard dari debu, remah, dan kotoran yang bikin tombol seret.',
                'harga'     => 35000,
                'durasi'    => '30 menit',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/cuci-keyboard.jpg',
            ],
            [
                'nama'      => 'Ganti Thermal Paste',
                'deskripsi' => 'Mengganti pasta thermal yang sudah mengering agar suhu processor kembali adem.',
                'harga'     => 50000,
                'durasi'    => '45 menit',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/ganti-thermal-paste.jpg',
            ],
            [
                'nama'      => 'Upgrade RAM',
                'deskripsi' => 'Menambah kapasitas memori supaya multitasking dan aplikasi berat berjalan lancar.',
                'harga'     => 100000,
                'durasi'    => '1 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/upgrade-ram.jpg',
            ],
            [
                'nama'      => 'Upgrade SSD',
                'deskripsi' => 'Memasang SSD NVMe/SATA agar booting dan buka aplikasi terasa jauh lebih cepat.',
                'harga'     => 100000,
                'durasi'    => '1 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/upgrade-ssd.jpg',
            ],
            [
                'nama'      => 'Ganti Baterai Laptop',
                'deskripsi' => 'Penggantian baterai yang sudah drop, lengkap dengan pengujian siklus pengisian.',
                'harga'     => 100000,
                'durasi'    => '1 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/ganti-baterai-laptop.jpg',
            ],
            [
                'nama'      => 'Repair Body Laptop',
                'deskripsi' => 'Perbaikan body, engsel, atau casing yang retak dan patah agar rapi kembali.',
                'harga'     => 150000,
                'durasi'    => '2 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/repair-body-laptop.jpg',
            ],
            [
                'nama'      => 'Ganti Layar Laptop',
                'deskripsi' => 'Penggantian LCD/LED laptop yang pecah atau bergaris dengan panel berkualitas.',
                'harga'     => 200000,
                'durasi'    => '2 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/ganti-layar-laptop.jpg',
            ],
            [
                'nama'      => 'Servis Kipas & Heatsink',
                'deskripsi' => 'Membersihkan kipas dan heatsink dari tumpukan debu penyebab panas berlebih.',
                'harga'     => 75000,
                'durasi'    => '1 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/servis-kipas-heatsink.jpg',
            ],
            [
                'nama'      => 'Ganti Housing Smartphone',
                'deskripsi' => 'Penggantian full housing smartphone agar tampilan kembali mulus seperti baru.',
                'harga'     => 50000,
                'durasi'    => '45 menit',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/ganti-housing-smartphone.jpg',
            ],
            [
                'nama'      => 'Ganti LCD Smartphone',
                'deskripsi' => 'Pemasangan LCD baru dengan hasil tanpa celah, tersedia pilihan ori maupun KW.',
                'harga'     => 175000,
                'durasi'    => '1 jam',
                'kategori'  => 'hardware',
                'gambar'    => 'gambar/layanan/ganti-lcd-smartphone.jpg',
            ],

            // ── Software ──────────────────────────────────────────────
            [
                'nama'      => 'Instal Ulang OS',
                'deskripsi' => 'Pasang ulang sistem operasi beserta driver resmi, bersih tanpa sampah bawaan.',
                'harga'     => 75000,
                'durasi'    => '1 jam',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/instal-ulang-os.jpg',
            ],
            [
                'nama'      => 'Flash BIOS',
                'deskripsi' => 'Memperbarui firmware BIOS untuk kompatibilitas dan stabilitas perangkat.',
                'harga'     => 50000,
                'durasi'    => '45 menit',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/flash-bios.jpg',
            ],
            [
                'nama'      => 'Custom ROM Smartphone',
                'deskripsi' => 'Memasang custom ROM agar performa dan fitur smartphone lebih segar.',
                'harga'     => 50000,
                'durasi'    => '45 menit',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/custom-rom-smartphone.jpg',
            ],
            [
                'nama'      => 'Root Smartphone',
                'deskripsi' => 'Akses penuh ke sistem Android untuk kebutuhan aplikasi dan kustomisasi lanjutan.',
                'harga'     => 50000,
                'durasi'    => '45 menit',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/root-smartphone.jpg',
            ],
            [
                'nama'      => 'Recovery Data',
                'deskripsi' => 'Menyelamatkan data penting dari drive atau memori yang bermasalah.',
                'harga'     => 125000,
                'durasi'    => '2 jam',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/recovery-data.jpg',
            ],
            [
                'nama'      => 'Tune-up & Optimasi',
                'deskripsi' => 'Membersihkan bloatware dan menyetel ulang performa agar perangkat kembali ngebut.',
                'harga'     => 60000,
                'durasi'    => '45 menit',
                'kategori'  => 'software',
                'gambar'    => 'gambar/layanan/tune-up-optimasi.jpg',
            ],
        ];

        // Simpan satu per satu
        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}
