<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 40);
            $table->string('description');
            $table->ipAddress('ip')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index('created_at');
        });

        Schema::create('health_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('norm', 160);
            $table->string('type', 30)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('status', 10)->default('verified');
            $table->string('source', 10)->default('import');
            $table->string('note', 200)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['norm', 'city']);
            $table->index('norm');
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('name', 120);
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('siswa')->cascadeOnDelete();
            $table->string('type', 10);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason');
            $table->string('submitted_by', 120)->nullable();
            $table->string('status', 12)->default('menunggu');
            $table->unsignedTinyInteger('score')->nullable();
            $table->string('verdict', 10)->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('review_note', 300)->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
            $table->index(['student_id', 'start_date']);
        });

        Schema::create('leave_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_request_id')->constrained('leave_requests')->cascadeOnDelete();
            $table->string('kind', 10);
            $table->string('path');
            $table->string('original_name', 200)->nullable();
            $table->string('mime', 60);
            $table->unsignedInteger('size');
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->char('sha256', 64)->index();
            $table->char('phash', 16)->nullable();
            $table->text('ocr_text')->nullable();
            $table->json('analysis')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->string('verdict', 10)->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_attachments');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('health_facilities');
        Schema::dropIfExists('activity_logs');
    }
};
