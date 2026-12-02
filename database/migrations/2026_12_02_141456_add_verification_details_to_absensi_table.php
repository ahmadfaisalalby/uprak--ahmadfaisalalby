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
        Schema::table('absensi', function (Blueprint $table) {
            $table->string('status_verifikasi', 20)->default('diterima');
            $table->string('foto_bukti')->nullable();
            $table->string('jenis_bukti', 30)->nullable();
            $table->text('keterangan')->nullable();
            $table->text('catatan_wali_kelas')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn([
                'status_verifikasi',
                'foto_bukti',
                'jenis_bukti',
                'keterangan',
                'catatan_wali_kelas',
                'diverifikasi_pada',
            ]);
        });
    }
};
