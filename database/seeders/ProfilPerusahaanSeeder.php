<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    /**
     * Data profil memakai info perusahaan yang sudah tampil di website.
     */
    public function run(): void
    {
        ProfilPerusahaan::updateOrCreate(
            ['id' => 1],
            [
                'nama'            => 'Fuadi Tech Care',
                'tagline'         => 'Service & Maintenance — cepat, rapi, dan bergaransi.',
                'deskripsi'       => 'Fuadi Tech Care adalah jasa cleaning & perawatan laptop dan smartphone. Kami menangani berbagai merk perangkat dengan teknisi berpengalaman dan peralatan profesional. Setiap pekerjaan bergaransi hingga 30 hari.',
                'alamat'          => 'Jl. Pean No. 1, Kota Tangerang, Banten, Indonesia',
                'telepon'         => '0851-7171-8105',
                'email'           => 'fuaditechcare@gmail.com',
                'whatsapp'        => '6285171718105',
                'instagram'       => 'https://instagram.com/fithranfuadi',
                'jam_operasional' => 'Senin – Sabtu, 09.00 – 17.00 WIB',
            ]
        );
    }
}
