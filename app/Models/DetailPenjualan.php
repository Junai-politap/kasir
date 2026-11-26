<?php

namespace App\Models;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualan';

    public const CREATED_AT = 'dibuat_pada';
    public const UPDATED_AT = 'diperbarui_pada';

    protected $casts = [
        'jumlah' => 'decimal:3',
        'harga_jual' => 'decimal:2',
        'harga_pokok' => 'decimal:2',
        'diskon' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function produk()
    {
        return $this->belongsTo(DataProduk::class, 'produk_id');
    }
}
