<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_course_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('mst_courses')->cascadeOnDelete();
            $table->foreignId('prerequisite_course_id')->constrained('mst_courses')->cascadeOnDelete();
            $table->string('min_grade', 5)->default('C');

            $table->unique(['course_id', 'prerequisite_course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_course_prerequisites');
    }
};
