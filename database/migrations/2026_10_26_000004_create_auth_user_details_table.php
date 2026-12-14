<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_user_details', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('auth_users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('auth_roles');
            $table->foreignId('faculty_id')->nullable()->constrained('mst_faculties')->nullOnDelete();
            $table->foreignId('major_id')->nullable()->constrained('mst_majors')->nullOnDelete();
            $table->string('identifier', 50);
            $table->string('full_name');
            $table->string('phone_number', 30)->nullable();
            $table->string('avatar')->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->uniqueSoftDelete('identifier');
            $table->uniqueSoftDelete('user_id');
            $table->index(['user_id', 'role_id', 'identifier', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_user_details');
    }
};
