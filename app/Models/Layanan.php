<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'durasi',
        'kategori',
        'gambar',
    ];

    /**
     * Label kategori yang rapi (mis. "hardware" -> "Hardware").
     */
    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori) {
            'hardware' => 'Hardware',
            'software' => 'Software',
            default    => ucfirst((string) $this->kategori),
        };
    }

    /**
     * Harga terformat Rupiah, mis. 50000 -> "Rp 50.000".
     */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    /**
     * Nama ikon Lucide yang cocok untuk tiap kategori.
     */
    public function getIkonAttribute(): string
    {
        return $this->kategori === 'software' ? 'app-window' : 'cpu';
    }
}
