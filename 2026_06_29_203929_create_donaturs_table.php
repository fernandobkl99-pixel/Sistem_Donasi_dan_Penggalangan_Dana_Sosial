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
    Schema::create('donaturs', function (Blueprint $table) {
        $table->id(); // Primary Key
        $table->string('nama_donatur');
        $table->string('email')->unique();
        $table->string('nomor_telepon')->nullable();
        $table->timestamps();
        });

    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donaturs');
    }
};
