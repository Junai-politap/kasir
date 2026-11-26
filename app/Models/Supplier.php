<?php

namespace App\Models;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $fillable = [
        'kode',
        'nama',
        'nama_kontak',
        'telepon',
        'email',
        'alamat',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];
}
