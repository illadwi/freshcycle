<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function cetak(Request $request)
{
    $transaksis = Transaksi::with(['pelanggan', 'layanan'])->orderBy('tgl_transaksi')->get();

    $from = $transaksis->first()?->tgl_transaksi;
    $until = $transaksis->max('tgl_selesai');

    return view('laporan.cetak', compact('transaksis', 'from', 'until'));
}

public function downloadPdf(Request $request)
{
    $transaksis = Transaksi::with(['pelanggan', 'layanan'])->orderBy('tgl_transaksi')->get();

    $from = $transaksis->first()?->tgl_transaksi;
    $until = $transaksis->max('tgl_selesai');

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf', compact('transaksis', 'from', 'until'));
    return $pdf->download('laporan-transaksi.pdf');
}
}
