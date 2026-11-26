<?php

namespace App\Models;

class RiwayatAktivitas extends Model
{
    protected $table = 'riwayat_aktivitas';

    protected $fillable = [
        'pengguna_id',
        'aksi',
        'modul',
        'deskripsi',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
