<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    public function index()
    {
        $konten = Konten::firstOrCreate(
            ['id' => 1],
            ['nama_toko' => 'Nacos Meal', 'judul' => 'Selamat Datang', 'sub_judul' => 'Toko camilan terbaik']
        );

        return view('admin.konten', compact('konten'));
    }

    public function update(Request $request)
    {
        $konten = Konten::firstOrCreate(['id' => 1]);

        $data = $request->validate([
            'nama_toko'   => 'required|string|max:255',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'judul'       => 'required|string|max:100',
            'sub_judul'   => 'required|string|max:255',
            'gambar_hero' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'instagram'   => 'nullable|string|max:255',
            'tiktok'      => 'nullable|string|max:255',
            'youtube'     => 'nullable|string|max:255',
            'x'           => 'nullable|string|max:255',
            'lokasi'      => 'nullable|string',
            'email'       => 'nullable|email|max:255',
        ]);

        if ($request->hasFile('logo')) {
            if ($konten->logo) {
                Storage::disk('public')->delete($konten->logo);
            }
            $data['logo'] = $request->file('logo')->store('konten', 'public');
        } else {
            unset($data['logo']);
        }

        if ($request->hasFile('gambar_hero')) {
            if ($konten->gambar_hero && ! str_starts_with($konten->gambar_hero, 'http')) {
                Storage::disk('public')->delete($konten->gambar_hero);
            }
            $data['gambar_hero'] = $request->file('gambar_hero')->store('konten', 'public');
        } else {
            unset($data['gambar_hero']);
        }

        $konten->update($data);

        return redirect()->route('admin.konten')->with('success', 'Konten toko berhasil diperbarui.');
    }
}
