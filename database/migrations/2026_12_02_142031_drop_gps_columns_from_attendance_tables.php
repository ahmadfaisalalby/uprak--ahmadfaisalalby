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
            $table->dropColumn(['latitude', 'longitude', 'akurasi_gps']);
        });

        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'polygon', 'radius', 'max_accuracy']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('akurasi_gps', 8, 2)->nullable();
        });

        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->json('polygon')->nullable();
            $table->unsignedBigInteger('radius')->default(50);
            $table->unsignedSmallInteger('max_accuracy')->default(20);
        });
    }
};
