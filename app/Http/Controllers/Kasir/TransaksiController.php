<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::all();
        $layanans = Layanan::all();
        $transaksis = Transaksi::with(['pelanggan', 'layanan'])->latest()->get();

        return view('kasir.transaksi.index', compact('pelanggans', 'layanans', 'transaksis'));
    }

    public function store(Request $request)
{
    $request->validate([
        'tgl_transaksi' => 'required|date',
        'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
        'id_layanan' => 'required|exists:layanan,id_layanan',
        'harga_layanan' => 'required|numeric',
        'berat' => 'required|numeric|min:1',
        'bayar' => 'required|numeric|min:0',
        'kembalian' => 'required|numeric|min:0',
        'tgl_selesai' => 'required|date|after_or_equal:tgl_transaksi',
    ]);

    // Hitung total harga
    $totalHarga = $request->harga_layanan * $request->berat;

    // Simpan data
    Transaksi::create([
        'tgl_transaksi' => $request->tgl_transaksi,
        'tgl_selesai' => $request->tgl_selesai,
        'id_pelanggan' => $request->id_pelanggan,
        'id_layanan' => $request->id_layanan,
        'harga_layanan' => $request->harga_layanan,
        'berat' => $request->berat,
        'total_harga' => $totalHarga, // tambahkan di sini
        'bayar' => $request->bayar,
        'kembalian' => $request->kembalian,
        'status' => $request->status,
    ]);

    return redirect()->route('kasir.transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
}
  

    public function updateStatus(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status = $request->status;
        $transaksi->save();

        return redirect()->route('kasir.transaksi.index')
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }





}
