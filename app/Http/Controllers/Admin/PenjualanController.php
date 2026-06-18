<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('produk')->latest()->paginate(10);
        // produk yang belum punya data penjualan (untuk dropdown tambah)
        $produkTersedia = Produk::whereDoesntHave('penjualan')->orderBy('nama_produk')->get();
        $produks = Produk::orderBy('nama_produk')->get();

        return view('admin.penjualan', compact('penjualans', 'produkTersedia', 'produks'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id'      => 'required|exists:produks,id|unique:penjualans,produk_id',
            'jumlah_terjual' => 'required|integer|min:0',
            'rate'           => 'required|numeric|min:0|max:5',
        ]);

        Penjualan::create($data);
        return redirect()->route('admin.penjualan')->with('success', 'Data penjualan berhasil ditambahkan.');
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $data = $request->validate([
            'jumlah_terjual' => 'required|integer|min:0',
            'rate'           => 'required|numeric|min:0|max:5',
        ]);

        $penjualan->update($data);
        return redirect()->route('admin.penjualan')->with('success', 'Data penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();
        return redirect()->route('admin.penjualan')->with('success', 'Data penjualan berhasil dihapus.');
    }
}
