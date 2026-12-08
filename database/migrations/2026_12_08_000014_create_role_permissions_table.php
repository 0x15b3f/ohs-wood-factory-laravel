<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->enum('role', ['worker', 'safety_officer', 'supervisor', 'admin']);
            $table->string('permission_code', 100);
            $table->boolean('is_allowed')->default(true);
            $table->unique(['role', 'permission_code'], 'uq_role_permission');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
