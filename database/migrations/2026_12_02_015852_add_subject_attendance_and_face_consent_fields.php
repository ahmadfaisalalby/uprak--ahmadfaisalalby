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
        Schema::table('sesi_absensi', function (Blueprint $table) {
            $table->string('mapel', 100)->nullable()->after('guru_id');
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->timestamp('persetujuan_wajah_pada')->nullable()->after('kode_ortu');
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->decimal('keakuratan_wajah', 8, 5)->nullable()->after('akurasi_gps');
            $table->string('jenis_liveness', 30)->nullable()->after('keakuratan_wajah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['keakuratan_wajah', 'jenis_liveness']);
        });

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropColumn('persetujuan_wajah_pada');
        });

        Schema::table('sesi_absensi', function (Blueprint $table) {
            $table->dropColumn('mapel');
        });
    }
};
