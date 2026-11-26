<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\Pengguna;
use App\Models\RiwayatStok;
use App\Services\PergerakanStokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatStokController extends Controller
{
    public function index()
    {
        $data['list_riwayat_stok'] = RiwayatStok::with(['produk', 'pengguna'])
            ->orderByDesc('dibuat_pada')->paginate(30);
        $data['list_produk'] = DataProduk::where('status_aktif', true)->orderBy('nama')->get();
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();

        return view('admin.transaksi.manajemen-stok', $data);
    }

    public function store(Request $request, PergerakanStokService $stokService)
    {
        $request->validate([
            'produk_id' => ['required', 'exists:data_produk,id'],
            'pengguna_id' => ['required', 'exists:pengguna,id'],
            'jenis_pergerakan' => ['required', 'in:penyesuaian_masuk,penyesuaian_keluar'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($request, $stokService): void {
            $masuk = $request->jenis_pergerakan === 'penyesuaian_masuk' ? (float) $request->jumlah : 0;
            $keluar = $request->jenis_pergerakan === 'penyesuaian_keluar' ? (float) $request->jumlah : 0;

            $stokService->catat(
                $request->produk_id,
                $request->pengguna_id,
                $masuk,
                $keluar,
                $request->jenis_pergerakan,
                'penyesuaian',
                null,
                $request->keterangan,
            );
        });

        return redirect('admin/transaksi/manajemen-stok')->with('success', 'Penyesuaian stok berhasil dicatat.');
    }
}
