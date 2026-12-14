<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sys_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->nullable()->constrained('auth_users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('actor_role', 100);
            $table->string('category', 50)->default('system');
            $table->string('action');
            $table->text('details')->nullable();
            $table->string('status', 30)->default('Success');
            $table->string('ip_address', 45)->nullable();

            $table->integer('is_active')->default(1);
            $table->integer('version')->default(0);
            $table->userFootprints();
            $table->epochTimestamps();
            $table->epochSoftDeletes();

            $table->index(['user_id', 'category', 'status', 'created_at', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sys_audit_logs');
    }
};
