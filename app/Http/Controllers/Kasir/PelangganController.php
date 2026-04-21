<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->get();
        return view('kasir.pelanggan.index', compact('pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'hp_pelanggan' => 'required|string|max:20',
            'alamat_pelanggan' => 'required|string',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'hp_pelanggan' => $request->hp_pelanggan,
            'alamat_pelanggan' => $request->alamat_pelanggan,
        ]);

        return redirect()->route('kasir.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }
}
