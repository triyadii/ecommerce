<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Varian;
use Illuminate\Http\Request;

class VarianController extends Controller
{
    public function index()
    {
        $varians = Varian::withCount('produks')->latest()->paginate(10);
        return view('admin.varian', compact('varians'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_varian' => 'required|string|max:255|unique:varians,nama_varian']);
        Varian::create($request->only('nama_varian'));
        return redirect()->route('admin.varian')->with('success', 'Varian berhasil ditambahkan.');
    }

    public function update(Request $request, Varian $varian)
    {
        $request->validate(['nama_varian' => 'required|string|max:255|unique:varians,nama_varian,' . $varian->id]);
        $varian->update($request->only('nama_varian'));
        return redirect()->route('admin.varian')->with('success', 'Varian berhasil diperbarui.');
    }

    public function destroy(Varian $varian)
    {
        if ($varian->produks()->exists()) {
            return redirect()->route('admin.varian')->with('error', 'Varian tidak bisa dihapus karena masih dipakai produk.');
        }
        $varian->delete();
        return redirect()->route('admin.varian')->with('success', 'Varian berhasil dihapus.');
    }
}
