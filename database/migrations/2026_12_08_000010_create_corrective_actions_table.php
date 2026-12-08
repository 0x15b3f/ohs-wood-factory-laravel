<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corrective_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->nullable()->constrained('incidents')->cascadeOnDelete();
            $table->foreignId('risk_assessment_id')->nullable()->constrained('risk_assessments')->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_category', 120);
            $table->text('action_description');
            $table->date('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->enum('status', ['open', 'in_progress', 'completed', 'overdue'])->default('open');
            $table->text('officer_notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->index(['incident_id', 'status'], 'idx_action_incident_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corrective_actions');
    }
};
