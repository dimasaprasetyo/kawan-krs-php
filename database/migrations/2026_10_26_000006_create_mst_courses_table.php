<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_courses', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('major_id')->nullable()->constrained('mst_majors')->nullOnDelete();
            $table->string('code', 30);
            $table->string('name');
            $table->integer('credits');
            $table->integer('recommended_semester')->default(1);
            $table->string('category', 100)->default('Teori & Praktikum');
            $table->string('type', 30)->default('Wajib');
            $table->string('status', 30)->default('Aktif');
            $table->text('description')->nullable();
            $table->string('default_schedule', 100)->nullable();
            $table->string('default_room', 100)->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete('code');
            $table->index(['major_id', 'code', 'recommended_semester', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_courses');
    }
};
