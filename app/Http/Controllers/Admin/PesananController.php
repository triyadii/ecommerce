<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::withCount('items')->latest()->paginate(10);
        return view('admin.pesanan', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('items');
        return response()->json($pesanan);
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,dibayar,dikirim,selesai,batal',
        ]);
        $pesanan->update($data);
        return redirect()->route('admin.pesanan')->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('admin.pesanan')->with('success', 'Pesanan berhasil dihapus.');
    }
}
