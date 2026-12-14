<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_majors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('faculty_id')->constrained('mst_faculties')->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->string('degree', 20)->default('S1');
            $table->integer('target_credits')->default(144);
            $table->text('description')->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete('code');
            $table->index(['faculty_id', 'code', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_majors');
    }
};
