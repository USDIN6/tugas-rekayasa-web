<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi beberapa order contoh agar laporan transaksi tidak kosong.
     */
    public function run(): void
    {
        $cari = fn (string $kata) => Layanan::where('nama', 'like', "%{$kata}%")->first();

        $contoh = [
            ['layanan' => 'cleaning', 'nama' => 'Rizky Pratama',  'email' => 'rizky.pratama@example.com',  'telepon' => '081234567801', 'perangkat' => 'Laptop Lenovo IdeaPad 3', 'keluhan' => 'Kipas berisik dan cepat panas.', 'status' => 'selesai', 'hari' => 9],
            ['layanan' => 'thermal',  'nama' => 'Dina Marlina',   'email' => 'dina.marlina@example.com',   'telepon' => '081234567802', 'perangkat' => 'Laptop Acer Aspire 5',    'keluhan' => 'Suhu tinggi saat rendering.',    'status' => 'selesai', 'hari' => 6],
            ['layanan' => 'ssd',      'nama' => 'Bagus Setiawan', 'email' => 'bagus.setiawan@example.com', 'telepon' => '081234567803', 'perangkat' => 'PC Desktop Rakitan',      'keluhan' => 'Mau upgrade ke NVMe 1TB.',       'status' => 'diproses', 'hari' => 3],
            ['layanan' => 'layar',    'nama' => 'Sinta Ayu',      'email' => 'sinta.ayu@example.com',      'telepon' => '081234567804', 'perangkat' => 'Laptop HP Pavilion 14',   'keluhan' => 'Layar retak setelah jatuh.',     'status' => 'menunggu', 'hari' => 1],
            ['layanan' => 'cleaning', 'nama' => 'Fajar Nugroho',  'email' => 'fajar.nugroho@example.com',  'telepon' => '081234567805', 'perangkat' => 'Smartphone Samsung A54',  'keluhan' => null,                             'status' => 'menunggu', 'hari' => 0],
        ];

        foreach ($contoh as $c) {
            $layanan = $cari($c['layanan']);

            if (! $layanan) {
                continue;
            }

            Order::create([
                'kode'            => 'ORD-' . now()->copy()->subDays($c['hari'])->format('Ymd') . '-' . strtoupper(substr(md5($c['email']), 0, 4)),
                'nama_pelanggan'  => $c['nama'],
                'email'           => $c['email'],
                'telepon'         => $c['telepon'],
                'perangkat'       => $c['perangkat'],
                'keluhan'         => $c['keluhan'],
                'layanan_id'      => $layanan->id,
                'harga'           => $layanan->harga,
                'status'          => $c['status'],
                'tanggal_selesai' => $c['status'] === 'selesai' ? now()->copy()->subDays($c['hari'])->addHours(4) : null,
                'created_at'      => now()->copy()->subDays($c['hari']),
                'updated_at'      => now()->copy()->subDays($c['hari']),
            ]);
        }
    }
}
