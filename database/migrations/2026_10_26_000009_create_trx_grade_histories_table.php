<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_grade_histories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('auth_users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('mst_courses')->cascadeOnDelete();
            $table->integer('taken_semester');
            $table->string('academic_year', 30)->default('2023/2024 Genap');
            $table->string('grade_letter', 5);
            $table->decimal('grade_point', 3, 2);
            $table->string('status', 30)->default('Lulus');

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete(['user_id', 'course_id', 'taken_semester']);
            $table->index(['user_id', 'taken_semester', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_grade_histories');
    }
};
