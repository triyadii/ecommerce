<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $fillable = [
        'produk_id',
        'jumlah_terjual',
        'rate',
    ];

    protected $casts = [
        'jumlah_terjual' => 'integer',
        'rate'           => 'float',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}
