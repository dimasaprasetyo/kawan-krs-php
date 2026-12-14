<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_study_plans', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('auth_users')->cascadeOnDelete();
            $table->integer('target_semester');
            $table->string('academic_year', 30)->default('2024/2025 Genap');
            $table->integer('target_credits')->default(20);
            $table->decimal('budget_amount', 12, 2)->default(7500000.00);
            $table->string('package_name')->nullable();
            $table->integer('total_credits')->default(0);
            $table->decimal('total_cost', 12, 2)->default(0.00);
            $table->string('status', 30)->default('DRAFT');
            $table->text('advisor_note')->nullable();
            $table->decimal('projected_semester_gpa', 4, 2)->nullable();
            $table->decimal('projected_total_gpa', 4, 2)->nullable();
            $table->boolean('is_final')->default(false);
            $table->integer('finalized_at')->nullable();
            $table->integer('approved_at')->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->index(['user_id', 'target_semester', 'status', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_study_plans');
    }
};
