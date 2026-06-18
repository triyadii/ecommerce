<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Produk extends Model
{
    protected $fillable = [
        'nama_produk',
        'harga',
        'gambar',
        'varian_id',
        'jenis_id',
        'keterangan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    // disertakan saat model di-serialize ke JSON (dipakai modal edit admin)
    protected $appends = ['gambar_url'];

    public function varian(): BelongsTo
    {
        return $this->belongsTo(Varian::class);
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(Jenis::class);
    }

    public function penjualan(): HasOne
    {
        return $this->hasOne(Penjualan::class);
    }

    /** Harga terformat, mis. "Rp 75.000" */
    protected function hargaRupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format((float) $this->harga, 0, ',', '.'));
    }

    /** URL gambar siap pakai: dukung URL lama (http) maupun file di storage. */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->gambar) {
                return null;
            }
            return str_starts_with($this->gambar, 'http')
                ? $this->gambar
                : Storage::disk('public')->url($this->gambar);
        });
    }
}
