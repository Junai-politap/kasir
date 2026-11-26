<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('pengguna_id', 36);
            $table->string('nomor_nota', 50)->unique();
            $table->dateTime('tanggal_penjualan');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->string('metode_pembayaran', 30)->default('tunai');
            $table->decimal('jumlah_dibayar', 15, 2)->default(0);
            $table->decimal('kembalian', 15, 2)->default(0);
            $table->string('status', 20)->default('selesai');
            $table->text('keterangan')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->foreign('pengguna_id')->references('id')->on('pengguna')->restrictOnDelete();
            $table->index(['tanggal_penjualan', 'status']);
            $table->index('metode_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
