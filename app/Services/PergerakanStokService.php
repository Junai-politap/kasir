<?php

namespace App\Services;

use App\Models\DataProduk;
use App\Models\RiwayatStok;
use Illuminate\Validation\ValidationException;

class PergerakanStokService
{
    public function catat(
        string $produkId,
        string $penggunaId,
        float $jumlahMasuk,
        float $jumlahKeluar,
        string $jenisPergerakan,
        ?string $jenisReferensi = null,
        ?string $referensiId = null,
        ?string $keterangan = null,
    ): DataProduk {
        $produk = DataProduk::query()->lockForUpdate()->findOrFail($produkId);
        $stokSebelum = (float) $produk->stok;
        $stokSesudah = round($stokSebelum + $jumlahMasuk - $jumlahKeluar, 3);

        if ($stokSesudah < 0) {
            throw ValidationException::withMessages([
                'stok' => "Stok {$produk->nama} tidak mencukupi. Stok tersedia: {$stokSebelum}.",
            ]);
        }

        $produk->stok = $stokSesudah;
        $produk->save();

        $riwayat = new RiwayatStok();
        $riwayat->produk_id = $produk->id;
        $riwayat->pengguna_id = $penggunaId;
        $riwayat->jenis_pergerakan = $jenisPergerakan;
        $riwayat->jenis_referensi = $jenisReferensi;
        $riwayat->referensi_id = $referensiId;
        $riwayat->jumlah_masuk = $jumlahMasuk;
        $riwayat->jumlah_keluar = $jumlahKeluar;
        $riwayat->stok_sebelum = $stokSebelum;
        $riwayat->stok_sesudah = $stokSesudah;
        $riwayat->keterangan = $keterangan;
        $riwayat->save();

        return $produk;
    }
}
