<?php

namespace App\Support;

use App\Models\Produk;
use Illuminate\Support\Collection;

class Cart
{
    private const KEY = 'cart';

    /** @return array<int,int> map produk_id => jumlah */
    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(int $produkId, int $jumlah = 1): void
    {
        $cart = self::raw();
        $cart[$produkId] = ($cart[$produkId] ?? 0) + max(1, $jumlah);
        session([self::KEY => $cart]);
    }

    public static function set(int $produkId, int $jumlah): void
    {
        $cart = self::raw();
        if ($jumlah <= 0) {
            unset($cart[$produkId]);
        } else {
            $cart[$produkId] = $jumlah;
        }
        session([self::KEY => $cart]);
    }

    public static function remove(int $produkId): void
    {
        $cart = self::raw();
        unset($cart[$produkId]);
        session([self::KEY => $cart]);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** Item keranjang lengkap dengan model produk & subtotal. */
    public static function content(): Collection
    {
        $cart = self::raw();
        if (empty($cart)) {
            return collect();
        }

        $produks = Produk::with(['varian', 'jenis'])
            ->whereIn('id', array_keys($cart))
            ->get()->keyBy('id');

        return collect($cart)
            ->map(function (int $jumlah, int $id) use ($produks) {
                $produk = $produks->get($id);
                if (! $produk) {
                    return null;
                }
                return (object) [
                    'produk'   => $produk,
                    'jumlah'   => $jumlah,
                    'subtotal' => (float) $produk->harga * $jumlah,
                ];
            })
            ->filter()
            ->values();
    }

    public static function subtotal(): float
    {
        return (float) self::content()->sum('subtotal');
    }
}
