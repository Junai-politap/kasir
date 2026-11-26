<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('penjualan_id', 36);
            $table->char('produk_id', 36);
            $table->string('nama_produk', 150);
            $table->string('kode_produk', 50)->nullable();
            $table->string('nama_satuan', 50)->nullable();
            $table->decimal('jumlah', 15, 3);
            $table->decimal('harga_jual', 15, 2);
            $table->decimal('harga_pokok', 15, 2);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->foreign('penjualan_id')->references('id')->on('penjualan')->restrictOnDelete();
            $table->foreign('produk_id')->references('id')->on('data_produk')->restrictOnDelete();
            $table->index('produk_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
