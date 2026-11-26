<?php

namespace App\Models;

use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DataProduk extends Model
{
    protected $table = 'data_produk';

    protected $fillable = [
        'kategori_produk_id',
        'satuan_produk_id',
        'kode_produk',
        'barcode',
        'nama',
        'keterangan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'gambar',
        'status_aktif',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'stok' => 'decimal:3',
        'stok_minimum' => 'decimal:3',
        'status_aktif' => 'boolean',
    ];

    public function kategoriProduk()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    public function satuanProduk()
    {
        return $this->belongsTo(SatuanProduk::class, 'satuan_produk_id');
    }

    public function handleUploadPoto(?UploadedFile $gambar): void
    {
        if ($gambar === null) {
            return;
        }

        $destination = 'public/app/data-produk';
        $directory = public_path($destination);
        $filename = time().'-'.Str::random(5).'.'.$gambar->extension();

        File::ensureDirectoryExists($directory);
        $gambar->move($directory, $filename);

        $this->handleDeletePoto();
        $this->gambar = $destination.'/'.$filename;
    }

    public function handleDeletePoto(): void
    {
        if ($this->gambar && str_starts_with($this->gambar, 'public/app/data-produk/')) {
            File::delete(public_path($this->gambar));
        }
    }

}
