<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataProduk;
use App\Models\DetailPembelian;
use App\Models\Pembelian;
use App\Models\Pengguna;
use App\Models\Supplier;
use App\Services\PergerakanStokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PembelianController extends Controller
{
    public function index()
    {
        $data['list_pembelian'] = Pembelian::with(['pemasok', 'pengguna'])
            ->orderByDesc('tanggal_pembelian')->get();

        return view('admin.transaksi.pembelian.index', $data);
    }

    public function create()
    {
        $data['list_supplier'] = Supplier::where('status_aktif', true)->orderBy('nama')->get();
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();
        $data['list_produk'] = DataProduk::with('satuanProduk')->where('status_aktif', true)->orderBy('nama')->get();

        return view('admin.transaksi.pembelian.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());
        $items = $this->itemsValid($request->items);

        DB::transaction(function () use ($request, $items): void {
            $pembelian = new Pembelian();
            $pembelian->pemasok_id = $request->pemasok_id;
            $pembelian->pengguna_id = $request->pengguna_id;
            $pembelian->nomor_pembelian = 'PB-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4));
            $pembelian->nomor_faktur_pemasok = $request->nomor_faktur_pemasok;
            $pembelian->tanggal_pembelian = $request->tanggal_pembelian;
            $pembelian->diskon = (float) ($request->diskon ?? 0);
            $pembelian->biaya_pengiriman = (float) ($request->biaya_pengiriman ?? 0);
            $pembelian->keterangan = $request->keterangan;
            $pembelian->status = 'draf';
            $pembelian->save();
            $pembelian->subtotal = $this->simpanDetail($pembelian, $items);
            $pembelian->total = max(0, (float) $pembelian->subtotal - (float) $pembelian->diskon + (float) $pembelian->biaya_pengiriman);
            $pembelian->save();
        });

        return redirect('admin/transaksi/pembelian')->with('success', 'Draf pembelian berhasil dibuat.');
    }

    public function show(string $id)
    {
        $data['pembelian'] = Pembelian::with(['pemasok', 'pengguna', 'detailPembelian.produk.satuanProduk'])->findOrFail($id);

        return view('admin.transaksi.pembelian.show', $data);
    }

    public function edit(string $id)
    {
        $data['pembelian'] = Pembelian::with('detailPembelian')->findOrFail($id);
        if ($data['pembelian']->status !== 'draf') {
            return redirect('admin/transaksi/pembelian')->with('error', 'Hanya pembelian berstatus draf yang dapat diedit.');
        }

        $data['list_supplier'] = Supplier::where('status_aktif', true)->orderBy('nama')->get();
        $data['list_pengguna'] = Pengguna::orderBy('nama_pengguna')->get();
        $data['list_produk'] = DataProduk::with('satuanProduk')->where('status_aktif', true)->orderBy('nama')->get();

        return view('admin.transaksi.pembelian.edit', $data);
    }

    public function update(Request $request, string $id)
    {
        $request->validate($this->rules());
        $items = $this->itemsValid($request->items);

        DB::transaction(function () use ($request, $id, $items): void {
            $pembelian = Pembelian::query()->lockForUpdate()->findOrFail($id);
            if ($pembelian->status !== 'draf') {
                abort(422, 'Hanya pembelian berstatus draf yang dapat diedit.');
            }

            $pembelian->pemasok_id = $request->pemasok_id;
            $pembelian->pengguna_id = $request->pengguna_id;
            $pembelian->nomor_faktur_pemasok = $request->nomor_faktur_pemasok;
            $pembelian->tanggal_pembelian = $request->tanggal_pembelian;
            $pembelian->diskon = (float) ($request->diskon ?? 0);
            $pembelian->biaya_pengiriman = (float) ($request->biaya_pengiriman ?? 0);
            $pembelian->keterangan = $request->keterangan;
            $pembelian->detailPembelian()->delete();
            $pembelian->subtotal = $this->simpanDetail($pembelian, $items);
            $pembelian->total = max(0, (float) $pembelian->subtotal - (float) $pembelian->diskon + (float) $pembelian->biaya_pengiriman);
            $pembelian->save();
        });

        return redirect('admin/transaksi/pembelian')->with('success', 'Pembelian berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $pembelian = Pembelian::findOrFail($id);
        if ($pembelian->status !== 'draf') {
            return redirect('admin/transaksi/pembelian')->with('error', 'Hanya pembelian berstatus draf yang dapat dihapus.');
        }

        DB::transaction(function () use ($pembelian): void {
            $pembelian->detailPembelian()->delete();
            $pembelian->delete();
        });

        return redirect('admin/transaksi/pembelian')->with('success', 'Draf pembelian berhasil dihapus.');
    }

    public function terima(string $id, PergerakanStokService $stokService)
    {
        DB::transaction(function () use ($id, $stokService): void {
            $pembelian = Pembelian::with('detailPembelian')->lockForUpdate()->findOrFail($id);
            if ($pembelian->status !== 'draf') {
                abort(422, 'Pembelian ini bukan draf.');
            }

            foreach ($pembelian->detailPembelian as $detail) {
                $stokService->catat(
                    $detail->produk_id,
                    $pembelian->pengguna_id,
                    (float) $detail->jumlah,
                    0,
                    'pembelian_masuk',
                    'pembelian',
                    $pembelian->id,
                    'Penerimaan '.$pembelian->nomor_pembelian,
                );
            }

            $pembelian->status = 'diterima';
            $pembelian->diterima_pada = now();
            $pembelian->save();
        });

        return redirect('admin/transaksi/pembelian/'.$id)->with('success', 'Pembelian diterima dan stok produk diperbarui.');
    }

    public function batalkan(string $id)
    {
        $pembelian = Pembelian::findOrFail($id);
        if ($pembelian->status !== 'draf') {
            return redirect('admin/transaksi/pembelian/'.$id)->with('error', 'Hanya pembelian berstatus draf yang dapat dibatalkan.');
        }

        $pembelian->status = 'dibatalkan';
        $pembelian->save();

        return redirect('admin/transaksi/pembelian/'.$id)->with('success', 'Pembelian dibatalkan.');
    }

    private function rules(): array
    {
        return [
            'pemasok_id' => ['required', 'exists:supplier,id'],
            'pengguna_id' => ['required', 'exists:pengguna,id'],
            'nomor_faktur_pemasok' => ['nullable', 'string', 'max:100'],
            'tanggal_pembelian' => ['required', 'date'],
            'diskon' => ['nullable', 'numeric', 'min:0'],
            'biaya_pengiriman' => ['nullable', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:data_produk,id'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
            'items.*.diskon' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    private function itemsValid(array $items): array
    {
        return array_values(array_filter($items, static fn ($item) => !empty($item['produk_id'])));
    }

    private function simpanDetail(Pembelian $pembelian, array $items): float
    {
        $subtotal = 0;
        foreach ($items as $item) {
            $produk = DataProduk::with('satuanProduk')->findOrFail($item['produk_id']);
            $jumlah = (float) $item['jumlah'];
            $harga = (float) $item['harga_beli'];
            $diskon = (float) ($item['diskon'] ?? 0);
            $nilai = max(0, ($jumlah * $harga) - $diskon);

            $detail = new DetailPembelian();
            $detail->produk_id = $produk->id;
            $detail->nama_produk = $produk->nama;
            $detail->kode_produk = $produk->kode_produk;
            $detail->nama_satuan = $produk->satuanProduk?->nama;
            $detail->jumlah = $jumlah;
            $detail->harga_beli = $harga;
            $detail->diskon = $diskon;
            $detail->subtotal = $nilai;
            $pembelian->detailPembelian()->save($detail);
            $subtotal += $nilai;
        }

        return round($subtotal, 2);
    }
}
