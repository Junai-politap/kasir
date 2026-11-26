<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\KategoriProduk;
use App\Models\Penjualan;
use App\Models\Pengguna;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = now()->startOfDay();
        $akhirHariIni = now()->endOfDay();

        $data['list_produk'] = DataProduk::with(['kategoriProduk', 'satuanProduk'])
            ->where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        $data['list_kategori'] = KategoriProduk::where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();

        $penjualanHariIni = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal_penjualan', [$hariIni, $akhirHariIni]);

        $data['total_penjualan_hari_ini'] = (clone $penjualanHariIni)->sum('total');
        $data['jumlah_transaksi_hari_ini'] = $penjualanHariIni->count();

        return view('kasir.index', $data);
    }
}
