<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_study_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_plan_id')->constrained('trx_study_plans')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('mst_courses')->cascadeOnDelete();
            $table->string('target_grade', 5)->nullable()->default('B');
            $table->decimal('target_point', 3, 2)->nullable()->default(3.00);
            $table->string('prerequisite_status', 30)->default('TERPENUHI');

            $table->unique(['study_plan_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_study_plan_items');
    }
};
