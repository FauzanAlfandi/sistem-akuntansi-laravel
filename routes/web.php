<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerkiraanController;
use App\Http\Controllers\JurnalUmumController;
use App\Http\Controllers\JurnalDetailController;
use App\Http\Controllers\BukuBesarController;
use App\Http\Controllers\SaldoAkunController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PemasokController;
use App\Http\Controllers\FakturPenjualanController;
use App\Http\Controllers\FakturPembelianController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\NeracaSaldoController;
use App\Http\Controllers\LaporanKeuanganController;

// Route untuk dashboard
Route::get('/', function () {
    return view('dashboard');
});

Route::resource('perkiraan', PerkiraanController::class);
Route::resource('jurnal_umum', JurnalUmumController::class);
Route::resource('jurnal_detail', JurnalDetailController::class);
Route::resource('buku_besar', BukuBesarController::class);
Route::resource('saldo_akun', SaldoAkunController::class);
Route::resource('pelanggan', PelangganController::class);
Route::resource('pemasok', PemasokController::class);
Route::resource('faktur_penjualan', FakturPenjualanController::class);
Route::resource('faktur_pembelian', FakturPembelianController::class);
Route::resource('pembayaran', PembayaranController::class);
Route::resource('neraca_saldo', NeracaSaldoController::class);
Route::resource('laporan_keuangan', LaporanKeuanganController::class);