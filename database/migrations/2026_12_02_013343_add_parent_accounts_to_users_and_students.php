<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'guru', 'siswa', 'orang_tua') NOT NULL");
        }

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->foreignId('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->string('nama_ortu', 60)->nullable()->after('nama');
            $table->string('no_ortu', 20)->nullable()->after('nama_ortu');
            $table->string('kode_ortu', 10)->nullable()->unique()->after('no_ortu');
            $table->foreignId('orang_tua_user_id')->nullable()->after('user_id')
                ->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('users')->where('role', 'orang_tua')->exists()) {
            throw new RuntimeException('Hapus atau alihkan akun orang tua sebelum rollback migrasi ini.');
        }

        if (DB::table('siswa')->whereNull('user_id')->exists()) {
            throw new RuntimeException('Isi user_id siswa sebelum rollback migrasi ini.');
        }

        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['orang_tua_user_id']);
            $table->dropUnique(['kode_ortu']);
            $table->dropColumn(['orang_tua_user_id', 'nama_ortu', 'no_ortu', 'kode_ortu']);

            $table->dropForeign(['user_id']);
            $table->foreignId('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'guru', 'siswa') NOT NULL");
        }
    }
};
