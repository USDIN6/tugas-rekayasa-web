<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    /** Daftar status yang valid. */
    public const STATUS = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

    protected $fillable = [
        'kode',
        'nama_pelanggan',
        'email',
        'telepon',
        'perangkat',
        'keluhan',
        'layanan_id',
        'harga',
        'status',
        'catatan_admin',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_selesai' => 'datetime',
        'harga'           => 'decimal:2',
    ];

    /**
     * Layanan yang di-order.
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    /**
     * Scope: order yang masih berjalan (belum selesai / batal).
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['menunggu', 'diproses']);
    }

    /**
     * Kode order terformat, mis. "ORD-20261207-AB12".
     */
    public function getKodeLabelAttribute(): string
    {
        return $this->kode;
    }

    /**
     * Harga terformat Rupiah, mis. 50000 -> "Rp 50.000".
     */
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    /**
     * Label status yang rapi untuk ditampilkan.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu'   => 'Menunggu',
            'diproses'   => 'Diproses',
            'selesai'    => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default      => ucfirst((string) $this->status),
        };
    }
}
