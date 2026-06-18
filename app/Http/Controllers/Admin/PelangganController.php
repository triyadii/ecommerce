<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->paginate(10);
        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_telepon'  => 'required|string|max:30',
            'kota'           => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'password'       => 'required|string|min:6',
            'status'         => 'required|boolean',
        ]);

        Pelanggan::create($data);
        return redirect()->route('admin.pelanggan')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'nomor_telepon'  => 'required|string|max:30',
            'kota'           => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'password'       => 'nullable|string|min:6',
            'status'         => 'required|boolean',
        ]);

        if (! $request->filled('password')) {
            unset($data['password']);
        }

        $pelanggan->update($data);
        return redirect()->route('admin.pelanggan')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('admin.pelanggan')->with('success', 'Pelanggan berhasil dihapus.');
    }

    public function activate(Pelanggan $pelanggan)
    {
        $pelanggan->update(['status' => ! $pelanggan->status]);
        $msg = $pelanggan->status ? 'Pelanggan berhasil diaktifkan.' : 'Pelanggan berhasil dinonaktifkan.';
        return redirect()->route('admin.pelanggan')->with('success', $msg);
    }
}
