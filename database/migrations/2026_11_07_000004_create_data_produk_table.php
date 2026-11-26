<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_produk', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('kategori_produk_id', 36);
            $table->char('satuan_produk_id', 36);
            $table->string('kode_produk', 50)->unique();
            $table->string('barcode', 100)->nullable();
            $table->string('nama', 150);
            $table->text('keterangan')->nullable();
            $table->decimal('harga_beli', 15, 2)->default(0);
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->decimal('stok', 15, 3)->default(0);
            $table->decimal('stok_minimum', 15, 3)->default(0);
            $table->string('gambar', 255)->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->foreign('kategori_produk_id')->references('id')->on('kategori_produk')->restrictOnDelete();
            $table->foreign('satuan_produk_id')->references('id')->on('satuan_produk')->restrictOnDelete();
            $table->index('barcode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_produk');
    }
};
