<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $fillable = [
        'nama',
        'tagline',
        'deskripsi',
        'alamat',
        'telepon',
        'email',
        'whatsapp',
        'instagram',
        'jam_operasional',
        'logo',
    ];

    /**
     * Ambil profil tunggal; buat baris kosong bila belum ada.
     */
    public static function ambil(): self
    {
        return static::first() ?? new static();
    }

    /**
     * Nomor WhatsApp terformat untuk link wa.me, mis. "6285171718105".
     */
    public function getWaLinkAttribute(): string
    {
        $nomor = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $nomor !== '' ? 'https://wa.me/' . $nomor : '#';
    }
}
