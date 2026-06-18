<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jenis;
use App\Models\Produk;
use App\Models\Varian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with(['varian', 'jenis'])->latest()->paginate(10);
        $varians = Varian::orderBy('nama_varian')->get();
        $jenis   = Jenis::orderBy('nama_jenis')->get();

        return view('admin.produk', compact('produks', 'varians', 'jenis'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        } else {
            unset($data['gambar']);
        }

        Produk::create($data);
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('gambar')) {
            // hapus file lama (kalau file storage, bukan URL lama)
            if ($produk->gambar && ! str_starts_with($produk->gambar, 'http')) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        } else {
            unset($data['gambar']);
        }

        $produk->update($data);
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && ! str_starts_with($produk->gambar, 'http')) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return redirect()->route('admin.produk')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'varian_id'   => 'required|exists:varians,id',
            'jenis_id'    => 'required|exists:jenis,id',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan'  => 'nullable|string',
        ]);
    }
}
