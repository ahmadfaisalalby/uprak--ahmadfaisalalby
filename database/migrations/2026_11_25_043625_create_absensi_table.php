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
    Schema::create('absensi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
        $table->foreignId('sesi_absensi_id')->constrained('sesi_absensi')->cascadeOnDelete();
        $table->date('tanggal');
        $table->time('waktu_absensi');
        $table->enum('status', ['hadir','izin','sakit'])->default('hadir');
        $table->decimal('latitude', 10, 7);
        $table->decimal('longitude', 10, 7);
        $table->decimal('akurasi_gps', 8, 2)->nullable();
        $table->timestamps();
        $table->unique(
            ['siswa_id', 'sesi_absensi_id'],
            'absensi_siswa_sesi_unique'
        );
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
