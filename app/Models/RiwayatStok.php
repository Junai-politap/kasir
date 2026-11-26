<?php

namespace App\Models;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';

    public $timestamps = false;

    protected $casts = [
        'jumlah_masuk' => 'decimal:3',
        'jumlah_keluar' => 'decimal:3',
        'stok_sebelum' => 'decimal:3',
        'stok_sesudah' => 'decimal:3',
        'dibuat_pada' => 'datetime',
    ];

    public function produk()
    {
        return $this->belongsTo(DataProduk::class, 'produk_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
