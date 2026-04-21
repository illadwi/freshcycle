<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class CekStatusController extends Controller
{
    public function index()
    {
        return view('customer.cek-status');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'no_transaksi' => 'required',
        ]);

        // Hilangkan prefix TRX bila ada
        $id = strtoupper($request->no_transaksi);
        $id = str_replace('TRX', '', $id);
        $id = trim($id);

        if (!is_numeric($id)) {
            return redirect()->route('cek-status.index')
                ->with('error', 'Nomor transaksi tidak valid.');
        }

        $transaksi = Transaksi::with(['pelanggan', 'layanan'])
            ->where('id_transaksi', intval($id))
            ->first();

        if ($transaksi) {
            return view('customer.cek-status', compact('transaksi'));
        } else {
            return redirect()->route('cek-status.index')
                ->with('error', 'Transaksi tidak ditemukan.');
        }
    }
}
