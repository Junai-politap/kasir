<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\Pembelian;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $hariIni = now()->startOfDay();
        $akhirHariIni = now()->endOfDay();

        $data['total_penjualan_hari_ini'] = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal_penjualan', [$hariIni, $akhirHariIni])
            ->sum('total');

        $data['jumlah_transaksi_hari_ini'] = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal_penjualan', [$hariIni, $akhirHariIni])
            ->count();

        $data['jumlah_produk'] = DataProduk::where('status_aktif', true)->count();

        $data['jumlah_stok_menipis'] = DataProduk::where('status_aktif', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->count();

        $data['jumlah_pembelian_draf'] = Pembelian::where('status', 'draf')->count();

        $data['produk_stok_menipis'] = DataProduk::with(['kategoriProduk', 'satuanProduk'])
            ->where('status_aktif', true)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(6)
            ->get();

        $data['penjualan_terbaru'] = Penjualan::with('pengguna')
            ->where('status', 'selesai')
            ->orderByDesc('tanggal_penjualan')
            ->limit(6)
            ->get();

        $tanggalMulai = now()->subDays(6)->startOfDay();
        $penjualanPerHari = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal_penjualan', [$tanggalMulai, $akhirHariIni])
            ->selectRaw('DATE(tanggal_penjualan) as tanggal, SUM(total) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $data['label_grafik'] = [];
        $data['nilai_grafik'] = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $data['label_grafik'][] = $tanggal->format('D d/m');
            $data['nilai_grafik'][] = (float) ($penjualanPerHari->get($tanggal->toDateString()) ?? 0);
        }

        return view('admin.index', $data);
    }
}
