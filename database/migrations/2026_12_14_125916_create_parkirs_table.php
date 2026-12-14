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
        Schema::create('parkirs', function (Blueprint $table) {
    $table->id();
    $table->string('id_parkir', 20)->unique();
    $table->string('gambar')->nullable();
    $table->string('nomor_plat', 15);
    $table->string('jenis_kendaraan', 30);
    $table->string('nama_pemilik', 100);
    $table->dateTime('jam_masuk');
    $table->dateTime('jam_keluar')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkirs');
    }
};
