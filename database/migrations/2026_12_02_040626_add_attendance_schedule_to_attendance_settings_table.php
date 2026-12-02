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
        Schema::table('attendance_settings', function (Blueprint $table): void {
            $table->time('jam_masuk')->default('07:00:00');
            $table->time('batas_terlambat')->default('07:15:00');
            $table->time('jam_pulang')->default('15:00:00');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_settings', function (Blueprint $table): void {
            $table->dropColumn(['jam_masuk', 'batas_terlambat', 'jam_pulang']);
        });
    }
};
