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
    Schema::create('kampanye_donasi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penerima_donasi_id')->constrained('penerima_donasi')->cascadeOnDelete();
    $table->foreignId('verifikator_admin_id')->nullable()->constrained('admin')->nullOnDelete();
    $table->string('judul_kampanye');
    $table->string('kategori');
    $table->text('deskripsi_lengkap');
    $table->decimal('target_dana', 15, 2);
    $table->decimal('dana_terkumpul', 15, 2)->default(0);
    $table->date('batas_waktu');
    $table->string('status_kampanye')->default('Pending');
    $table->timestamps();

    });


    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kampanye_donasi');
    }
};
