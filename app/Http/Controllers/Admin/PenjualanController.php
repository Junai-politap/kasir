<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Pengguna;
use App\Services\PergerakanStokService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index()
    {
        $data['list_penjualan'] = Penjualan::with('pengguna')->orderByDesc('tanggal_penjualan')->get();

        return view('admin.transaksi.penjualan.index', $data);
    }

    public function create()
    {
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();
        $data['list_produk'] = DataProduk::with('satuanProduk')->where('status_aktif', true)->orderBy('nama')->get();

        return view('admin.transaksi.penjualan.create', $data);
    }

    public function store(Request $request, PergerakanStokService $stokService): RedirectResponse
    {
        $request->validate([
            'pengguna_id' => ['required', 'exists:pengguna,id'],
            'tanggal_penjualan' => ['required', 'date'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'metode_pembayaran' => ['required', 'in:tunai,qris,transfer'],
            'jumlah_dibayar' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:data_produk,id'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0'],
            'items.*.diskon' => ['nullable', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($request, $stokService): void {
            $penjualan = new Penjualan();
            $penjualan->pengguna_id = $request->pengguna_id;
            $penjualan->nomor_nota = 'PJ-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
            $penjualan->tanggal_penjualan = $request->tanggal_penjualan;
            $penjualan->diskon = (float) ($request->diskon ?? 0);
            $penjualan->metode_pembayaran = $request->metode_pembayaran;
            $penjualan->jumlah_dibayar = (float) $request->jumlah_dibayar;
            $penjualan->keterangan = $request->keterangan;
            $penjualan->status = 'selesai';
            $penjualan->save();

            $subtotal = 0;
            $items = array_values(array_filter($request->items, static fn ($item) => !empty($item['produk_id'])));
            foreach ($items as $item) {
                $produk = DataProduk::with('satuanProduk')->findOrFail($item['produk_id']);
                $jumlah = (float) $item['jumlah'];
                $hargaJual = (float) $produk->harga_jual;
                $hargaPokok = (float) $produk->harga_beli;
                $diskonItem = (float) ($item['diskon'] ?? 0);
                $nilai = max(0, ($jumlah * $hargaJual) - $diskonItem);

                $detail = new DetailPenjualan();
                $detail->produk_id = $produk->id;
                $detail->nama_produk = $produk->nama;
                $detail->kode_produk = $produk->kode_produk;
                $detail->nama_satuan = $produk->satuanProduk?->nama;
                $detail->jumlah = $jumlah;
                $detail->harga_jual = $hargaJual;
                $detail->harga_pokok = $hargaPokok;
                $detail->diskon = $diskonItem;
                $detail->subtotal = $nilai;
                $penjualan->detailPenjualan()->save($detail);
                $subtotal += $nilai;

                $stokService->catat(
                    $produk->id,
                    $penjualan->pengguna_id,
                    0,
                    $jumlah,
                    'penjualan_keluar',
                    'penjualan',
                    $penjualan->id,
                    'Penjualan '.$penjualan->nomor_nota,
                );
            }

            $subtotal = round($subtotal, 2);
            $total = max(0, $subtotal - (float) $penjualan->diskon);
            if ((float) $penjualan->jumlah_dibayar < $total) {
                throw ValidationException::withMessages([
                    'jumlah_dibayar' => 'Jumlah pembayaran kurang dari total transaksi.',
                ]);
            }

            $penjualan->subtotal = $subtotal;
            $penjualan->total = $total;
            $penjualan->kembalian = round((float) $penjualan->jumlah_dibayar - $total, 2);
            $penjualan->save();
        });

        $urlRedirect = $request->input('_redirect_to') === 'kasir'
            ? 'kasir'
            : 'admin/transaksi/penjualan';

        return redirect($urlRedirect)->with('success', 'Transaksi penjualan berhasil disimpan.');
    }

    public function show(string $id)
    {
        $data['penjualan'] = Penjualan::with(['pengguna', 'detailPenjualan'])->findOrFail($id);

        return view('admin.transaksi.penjualan.show', $data);
    }

    public function batalkan(string $id, PergerakanStokService $stokService)
    {
        DB::transaction(function () use ($id, $stokService): void {
            $penjualan = Penjualan::with('detailPenjualan')->lockForUpdate()->findOrFail($id);
            if ($penjualan->status !== 'selesai') {
                abort(422, 'Transaksi ini tidak dapat dibatalkan.');
            }

            foreach ($penjualan->detailPenjualan as $detail) {
                $stokService->catat(
                    $detail->produk_id,
                    $penjualan->pengguna_id,
                    (float) $detail->jumlah,
                    0,
                    'penjualan_dibatalkan',
                    'penjualan',
                    $penjualan->id,
                    'Pembatalan '.$penjualan->nomor_nota,
                );
            }

            $penjualan->status = 'dibatalkan';
            $penjualan->save();
        });

        return redirect('admin/transaksi/penjualan/'.$id)->with('success', 'Penjualan dibatalkan dan stok dikembalikan.');
    }
}
