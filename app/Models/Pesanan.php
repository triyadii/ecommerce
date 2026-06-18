<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'nama',
        'nomor_telepon',
        'kota',
        'alamat_lengkap',
        'metode_pembayaran',
        'subtotal',
        'ongkir',
        'total',
        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'ongkir'   => 'decimal:2',
        'total'    => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
