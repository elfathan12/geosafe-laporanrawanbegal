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
    Schema::create('titik_rawans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_jalan');
        $table->text('keterangan');
        $table->decimal('latitude', 10, 8); // Menyimpan titik lintang
        $table->decimal('longitude', 11, 8); // Menyimpan titik bujur
        $table->string('tingkat_kerawanan'); // Contoh: Tinggi, Sedang, Rendah
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titik_rawans');
    }
};
