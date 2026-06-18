<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index()
    {
        $jenis = Jenis::withCount('produks')->latest()->paginate(10);
        return view('admin.jenis', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jenis' => 'required|string|max:255|unique:jenis,nama_jenis']);
        Jenis::create($request->only('nama_jenis'));
        return redirect()->route('admin.jenis')->with('success', 'Jenis berhasil ditambahkan.');
    }

    public function update(Request $request, Jenis $jenis)
    {
        $request->validate(['nama_jenis' => 'required|string|max:255|unique:jenis,nama_jenis,' . $jenis->id]);
        $jenis->update($request->only('nama_jenis'));
        return redirect()->route('admin.jenis')->with('success', 'Jenis berhasil diperbarui.');
    }

    public function destroy(Jenis $jenis)
    {
        if ($jenis->produks()->exists()) {
            return redirect()->route('admin.jenis')->with('error', 'Jenis tidak bisa dihapus karena masih dipakai produk.');
        }
        $jenis->delete();
        return redirect()->route('admin.jenis')->with('success', 'Jenis berhasil dihapus.');
    }
}
