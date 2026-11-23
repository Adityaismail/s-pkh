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
    Schema::create('pengaturan_desa', function (Blueprint $table) {
            $table->id();

            // Kode wilayah dirujuk ke wilayah.kode; nama disalin supaya PDF tidak perlu join
            $table->string('kode_provinsi', 2);
            $table->string('kode_kabkota', 4);
            $table->string('kode_kecamatan', 6);
            $table->string('kode_desa', 10);
            $table->string('provinsi');
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('nama_desa');

            $table->string('kode_pos', 5)->nullable();
            $table->text('alamat_kantor');
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();

            $table->string('nama_kades');
            $table->string('nip_kades', 30)->nullable();
            $table->string('nama_kasi_kesra');
            $table->string('nip_kasi_kesra', 30)->nullable();

            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_desa');
    }
};
