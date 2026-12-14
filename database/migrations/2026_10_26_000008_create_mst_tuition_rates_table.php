<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_tuition_rates', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('major_id')->nullable()->constrained('mst_majors')->nullOnDelete();
            $table->string('code', 50);
            $table->string('scheme_name');
            $table->text('description')->nullable();
            $table->string('cohort', 10);
            $table->integer('semester')->default(1);
            $table->string('academic_year', 20)->default('2024/2025');
            $table->decimal('credit_fee', 12, 2)->default(0.00);
            $table->decimal('fixed_fee', 12, 2)->default(0.00);

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete('code');
            $table->index(['major_id', 'cohort', 'semester', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_tuition_rates');
    }
};
