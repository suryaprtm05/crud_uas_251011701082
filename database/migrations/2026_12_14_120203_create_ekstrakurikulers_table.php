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
    Schema::create('ekstrakurikulers', function (Blueprint $table) {
        $table->id('id_kegiatan'); // Primary Key sesuai soal
        $table->string('gambar')->nullable();
        $table->string('nama_kegiatan');
        $table->string('hari');
        $table->string('waktu');
        $table->string('pembina');
        $table->text('deskripsi')->nullable(); // Kolom tambahan opsional untuk mempercantik tampilan depan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikulers');
    }
};
