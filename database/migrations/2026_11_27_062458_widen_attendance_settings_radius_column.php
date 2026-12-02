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
        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('radius')->default(50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('attendance_settings')->where('radius', '>', 65535)->exists()) {
            throw new RuntimeException('Cannot shrink attendance radius while a value exceeds 65535 meters.');
        }

        Schema::table('attendance_settings', function (Blueprint $table) {
            $table->unsignedSmallInteger('radius')->default(50)->change();
        });
    }
};
