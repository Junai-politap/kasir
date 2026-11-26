<?php

namespace App\Models;

class Pembelian extends Model
{
    protected $table = 'pembelian';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diperbarui_pada';

    protected $casts = [
        'tanggal_pembelian' => 'datetime',
        'diterima_pada' => 'datetime',
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'biaya_pengiriman' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function pemasok()
    {
        return $this->belongsTo(Supplier::class, 'pemasok_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }
}
