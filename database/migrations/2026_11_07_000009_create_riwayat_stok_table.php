<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_stok', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('produk_id', 36);
            $table->char('pengguna_id', 36);
            $table->string('jenis_pergerakan', 30);
            $table->string('jenis_referensi', 30)->nullable();
            $table->char('referensi_id', 36)->nullable();
            $table->decimal('jumlah_masuk', 15, 3)->default(0);
            $table->decimal('jumlah_keluar', 15, 3)->default(0);
            $table->decimal('stok_sebelum', 15, 3);
            $table->decimal('stok_sesudah', 15, 3);
            $table->text('keterangan')->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('produk_id')->references('id')->on('data_produk')->restrictOnDelete();
            $table->foreign('pengguna_id')->references('id')->on('pengguna')->restrictOnDelete();
            $table->index(['produk_id', 'dibuat_pada']);
            $table->index(['jenis_referensi', 'referensi_id']);
            $table->index('pengguna_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_stok');
    }
};
