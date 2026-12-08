<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email', 190)->unique();
            $table->string('phone', 20);
            $table->string('password_hash', 255);
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('job_title', 120)->nullable();
            $table->enum('role', ['worker', 'safety_officer', 'supervisor', 'admin'])->default('worker');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->index(['role', 'department_id'], 'idx_ohs_user_role_dept');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
