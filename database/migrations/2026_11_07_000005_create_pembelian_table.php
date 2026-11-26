<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->char('id', 36)->primary();
            $table->char('pemasok_id', 36);
            $table->char('pengguna_id', 36);
            $table->string('nomor_pembelian', 50)->unique();
            $table->string('nomor_faktur_pemasok', 100)->nullable();
            $table->dateTime('tanggal_pembelian');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('diskon', 15, 2)->default(0);
            $table->decimal('biaya_pengiriman', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->string('status', 20)->default('draf');
            $table->dateTime('diterima_pada')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();

            $table->foreign('pemasok_id')->references('id')->on('supplier')->restrictOnDelete();
            $table->foreign('pengguna_id')->references('id')->on('pengguna')->restrictOnDelete();
            $table->index(['tanggal_pembelian', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
