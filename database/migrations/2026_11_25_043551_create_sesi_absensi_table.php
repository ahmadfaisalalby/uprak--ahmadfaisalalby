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
    Schema::create('sesi_absensi', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kelas_id')
            ->constrained('kelas')
            ->restrictOnDelete();

        $table->foreignId('guru_id')
            ->constrained('guru')
            ->restrictOnDelete();

        $table->string('token_qr', 100)->nullable()->unique();

        $table->dateTime('mulai_sesi');
        $table->dateTime('selesai_sesi')->nullable();

        $table->enum('status', ['aktif', 'selesai'])
            ->default('aktif');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesi_absensi');
    }
};
