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
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->string('level', 10);
            $table->string('kode_induk', 10)->nullable()->index();
            $table->string('kode_pos', 5)->nullable();
            $table->timestamps();

            $table->index(['level', 'kode_induk']);
        });

        // Riwayat impor: versi data, sumber, tanggal (sesuai PRD M14)
        Schema::create('wilayah_impor', function (Blueprint $table) {
            $table->id();
            $table->string('sumber');
            $table->string('versi')->nullable();
            $table->unsignedInteger('jumlah_baris');
            $table->unsignedInteger('jumlah_baru');
            $table->unsignedInteger('jumlah_berubah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah_impor');
        Schema::dropIfExists('wilayah');
    }
};
