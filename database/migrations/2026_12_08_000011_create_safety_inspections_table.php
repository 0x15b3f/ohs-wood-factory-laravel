<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_inspections', function (Blueprint $table) {
            $table->id();
            $table->string('inspection_code', 32)->unique();
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->date('inspection_date');
            $table->string('checklist_area', 180);
            $table->text('findings')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'needs_action', 'cancelled'])->default('scheduled');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_inspections');
    }
};
