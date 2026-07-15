<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void

    {
    Schema::create('transaksi_donasi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('donatur_id')->constrained('donaturs')->cascadeOnDelete();
    $table->foreignId('kampanye_donasi_id')->constrained('kampanye_donasi')->cascadeOnDelete();
    $table->string('nomor_invoice')->unique();
    $table->decimal('nominal_donasi', 15, 2);
    $table->string('metode_pembayaran');
    $table->dateTime('waktu_transaksi');
    $table->string('status_pembayaran')->default('Menunggu');
    $table->text('pesan_dukungan')->nullable();
    $table->timestamps();

    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_donasi');
    }
};
