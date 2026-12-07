<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * Artikel yang sudah tayang, terbaru dulu.
     */
    public function scopeTerpublikasi($query)
    {
        return $query->where('status', 'publikasi')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at');
    }
}
