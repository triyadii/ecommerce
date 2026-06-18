<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, Produk $produk)
    {
        $jumlah = max(1, (int) $request->input('jumlah', 1));
        Cart::add($produk->id, $jumlah);

        if ($request->input('action') === 'checkout') {
            return redirect()->route('checkout');
        }

        return back()->with('success', "\"{$produk->nama_produk}\" ditambahkan ke keranjang.");
    }

    public function update(Request $request, Produk $produk)
    {
        Cart::set($produk->id, (int) $request->input('jumlah', 1));

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Produk $produk)
    {
        Cart::remove($produk->id);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
