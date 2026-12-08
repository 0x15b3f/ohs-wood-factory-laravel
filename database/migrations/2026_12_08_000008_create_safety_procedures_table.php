<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_procedures', function (Blueprint $table) {
            $table->id();
            $table->string('procedure_code', 40)->unique();
            $table->string('problem_type', 150);
            $table->string('procedure_title', 180);
            $table->longText('procedure_steps');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('version_no')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->index(['problem_type', 'is_active'], 'idx_procedure_type_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_procedures');
    }
};
