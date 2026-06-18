<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'produk'         => Produk::count(),
            'pesanan'        => Pesanan::count(),
            'pesanan_baru'   => Pesanan::where('status', 'pending')->count(),
            'pelanggan'      => Pelanggan::count(),
            'user'           => User::count(),
            'pendapatan'     => Pesanan::whereIn('status', ['dibayar', 'dikirim', 'selesai'])->sum('total'),
        ];

        $pesananTerbaru = Pesanan::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pesananTerbaru'));
    }
}
