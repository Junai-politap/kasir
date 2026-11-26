<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataProdukController;
use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\PembelianController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\RiwayatAktivitasController;
use App\Http\Controllers\Admin\RiwayatStokController;
use App\Http\Controllers\Admin\SatuanProdukController;
use App\Http\Controllers\Admin\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);
Route::resource('/kategori-produk', KategoriProdukController::class);
Route::resource('/satuan-produk', SatuanProdukController::class);
Route::resource('/data-supplier', SupplierController::class);
Route::post('/data-produk/import', [DataProdukController::class, 'import']);
Route::get('/data-produk/template-import', [DataProdukController::class, 'templateImport']);
Route::resource('/data-produk', DataProdukController::class);
Route::resource('/pengguna', PenggunaController::class);
Route::resource('/riwayat-aktivitas', RiwayatAktivitasController::class);
Route::resource('/transaksi/pembelian', PembelianController::class);
Route::post('/transaksi/pembelian/{id}/terima', [PembelianController::class, 'terima']);
Route::post('/transaksi/pembelian/{id}/batalkan', [PembelianController::class, 'batalkan']);
Route::resource('/transaksi/penjualan', PenjualanController::class);
Route::post('/transaksi/penjualan/{id}/batalkan', [PenjualanController::class, 'batalkan']);
Route::resource('/transaksi/manajemen-stok', RiwayatStokController::class);
