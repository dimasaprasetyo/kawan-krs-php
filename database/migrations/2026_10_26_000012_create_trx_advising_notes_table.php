<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx_advising_notes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('advisor_id')->constrained('auth_users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('auth_users')->cascadeOnDelete();
            $table->foreignId('study_plan_id')->nullable()->constrained('trx_study_plans')->nullOnDelete();
            $table->date('note_date');
            $table->string('topic');
            $table->text('note');
            $table->string('approval_status', 100)->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->index(['advisor_id', 'student_id', 'note_date', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx_advising_notes');
    }
};
