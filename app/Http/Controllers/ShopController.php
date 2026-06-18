<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Produk;
use App\Models\Varian;
use App\Support\Cart;

class ShopController extends Controller
{
    public function home()
    {
        return view('shop.home');
    }

    public function catalog()
    {
        $produks = Produk::with(['varian', 'jenis', 'penjualan'])->latest()->get();
        $jenis   = Jenis::orderBy('nama_jenis')->get();
        $varians = Varian::orderBy('nama_varian')->get();

        return view('shop.catalog', compact('produks', 'jenis', 'varians'));
    }

    public function product(?Produk $produk = null)
    {
        $produk = ($produk?->exists ? $produk : Produk::query()->first())
            ?->load(['varian', 'jenis', 'penjualan']);

        abort_if($produk === null, 404, 'Belum ada produk.');

        $varians = Varian::orderBy('nama_varian')->get();

        // Produk pengganti saat memilih varian lain pada jenis yang sama
        $varianTargets = Produk::where('jenis_id', $produk->jenis_id)->get()->keyBy('varian_id');

        $related = Produk::with(['jenis', 'penjualan'])
            ->where('id', '!=', $produk->id)
            ->latest()->take(4)->get();

        return view('shop.product-detail', compact('produk', 'varians', 'related', 'varianTargets'));
    }

    public function checkout()
    {
        $items    = Cart::content();
        $subtotal = Cart::subtotal();
        $ongkir   = $items->isEmpty() ? 0 : 15000;
        $total    = $subtotal + $ongkir;

        return view('shop.checkout', compact('items', 'subtotal', 'ongkir', 'total'));
    }
}
