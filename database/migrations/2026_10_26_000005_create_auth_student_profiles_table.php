<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_student_profiles', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('auth_users')->cascadeOnDelete();
            $table->foreignId('advisor_id')->nullable()->constrained('auth_users')->nullOnDelete();
            $table->string('cohort', 10)->default('2024');
            $table->integer('current_semester')->default(1);
            $table->decimal('gpa', 3, 2)->default(0.00);
            $table->integer('passed_credits')->default(0);
            $table->integer('target_credits')->default(144);
            $table->integer('active_credits')->default(0);
            $table->string('academic_status', 100)->default('Mahasiswa Aktif');
            $table->string('graduation_prospect', 150)->default('On Track');
            $table->string('track', 100)->default('Reguler');
            $table->integer('toefl_score')->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete('user_id');
            $table->index(['user_id', 'advisor_id', 'cohort', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_student_profiles');
    }
};
