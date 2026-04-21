<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaksi;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\KasirLoginController;
use App\Http\Controllers\Auth\KasirRegisterController;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Http\Controllers\Kasir\PelangganController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Customer\CekStatusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});


Route::get('/pilih-role', function (\Illuminate\Http\Request $request) {
    $role = $request->input('role');

    if ($role === 'admin') {
        return redirect('/admin/login'); // arahkan ke form admin
    } elseif ($role === 'kasir') {
        return redirect('/kasir/login'); 
    }

    return redirect('/')->with('error', 'Peran tidak valid.');
});

Route::get('/kasir/login', [KasirLoginController::class, 'showLoginForm'])->name('kasir.login');
Route::post('/kasir/login', [KasirLoginController::class, 'login']);

Route::get('/kasir/register', [KasirRegisterController::class, 'showRegistrationForm'])->name('kasir.register');
Route::post('/kasir/register', [KasirRegisterController::class, 'register']);

Route::get('/kasir/dashboard', function () {
    $totalTransaksi = \App\Models\Transaksi::count();
    $totalPelanggan = \App\Models\Pelanggan::count();
    $jumlahLayanan = \App\Models\Layanan::count();

    return view('kasir.dashboard', compact('totalTransaksi', 'totalPelanggan', 'jumlahLayanan'));
})->name('kasir.dashboard');


Route::get('/kasir/layanan', function () {
    $layanans = Layanan::all();
    return view('kasir.layanan.index', compact('layanans'));
});


Route::get('/kasir/pelanggan', [PelangganController::class, 'index'])->name('kasir.pelanggan.index');
Route::post('/kasir/pelanggan', [PelangganController::class, 'store'])->name('kasir.pelanggan.store');

Route::put('/kasir/transaksi/{id}/update-status', [TransaksiController::class, 'updateStatus'])
    ->name('kasir.transaksi.updateStatus');

Route::get('/kasir/transaksi', [TransaksiController::class, 'index'])->name('kasir.transaksi.index');
Route::post('/kasir/transaksi', [TransaksiController::class, 'store'])->name('kasir.transaksi.store');

Route::post('/logout', [KasirLoginController::class, 'logout'])->name('kasir.logout');


Route::get('/struk/{id}', function ($id) {
    $transaksi = Transaksi::with(['pelanggan', 'layanan'])->findOrFail($id);
    return view('struk.cetak', compact('transaksi'));
});


Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
Route::get('/laporan/pdf', [LaporanController::class, 'downloadPdf'])->name('laporan.pdf');


Route::get('/cek-status', [CekStatusController::class, 'index'])->name('cek-status.index');
Route::post('/cek-status', [CekStatusController::class, 'cari'])->name('cek-status.cari');
