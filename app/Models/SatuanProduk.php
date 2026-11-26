<?php

namespace App\Models;

class SatuanProduk extends Model
{
    protected $table = 'satuan_produk';

    protected $fillable = [
        'nama',
        'singkatan',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];
}
