<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jalur_rawans', function (Blueprint $table) {
            // Menambahkan kolom status dengan default 'pending'
            $table->enum('status', ['pending', 'approved'])->default('pending')->after('geojson');
        });
    }

    public function down(): void
    {
        Schema::table('jalur_rawans', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};