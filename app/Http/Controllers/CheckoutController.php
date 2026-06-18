<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private const ONGKIR = 15000;

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'              => 'required|string|max:255',
            'nomor_telepon'     => 'required|string|max:30',
            'kota'              => 'required|string|max:100',
            'alamat_lengkap'    => 'required|string',
            'metode_pembayaran' => 'required|in:transfer,ewallet',
        ], [
            'required' => 'Kolom ini wajib diisi.',
        ]);

        $items = Cart::content();
        if ($items->isEmpty()) {
            return redirect()->route('checkout')
                ->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = (float) $items->sum('subtotal');
        $ongkir   = self::ONGKIR;
        $total    = $subtotal + $ongkir;

        $pesanan = DB::transaction(function () use ($data, $items, $subtotal, $ongkir, $total) {
            $pesanan = Pesanan::create([
                'pelanggan_id'      => null, // guest checkout (login pelanggan belum diaktifkan)
                'nama'              => $data['nama'],
                'nomor_telepon'     => $data['nomor_telepon'],
                'kota'              => $data['kota'],
                'alamat_lengkap'    => $data['alamat_lengkap'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'subtotal'          => $subtotal,
                'ongkir'            => $ongkir,
                'total'             => $total,
                'status'            => 'pending',
            ]);

            foreach ($items as $item) {
                $pesanan->items()->create([
                    'produk_id'   => $item->produk->id,
                    'nama_produk' => $item->produk->nama_produk,
                    'harga'       => $item->produk->harga,
                    'jumlah'      => $item->jumlah,
                    'subtotal'    => $item->subtotal,
                ]);
            }

            return $pesanan;
        });

        Cart::clear();

        return redirect()->route('checkout.success', $pesanan)
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function success(Pesanan $pesanan)
    {
        $pesanan->load('items');

        return view('shop.checkout-success', compact('pesanan'));
    }
}
