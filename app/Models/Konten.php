<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Konten extends Model
{
    protected $fillable = [
        'nama_toko',
        'logo',
        'gambar_hero',
        'judul',
        'sub_judul',
        'instagram',
        'tiktok',
        'youtube',
        'x',
        'lokasi',
        'email',
    ];

    /** URL logo siap pakai (file storage). */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->logo ? Storage::disk('public')->url($this->logo) : null);
    }

    /** URL gambar hero: dukung URL lama (http) maupun file storage. */
    protected function heroUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->gambar_hero) {
                return null;
            }
            return str_starts_with($this->gambar_hero, 'http')
                ? $this->gambar_hero
                : Storage::disk('public')->url($this->gambar_hero);
        });
    }
}
