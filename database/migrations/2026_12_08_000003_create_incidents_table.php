<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_code', 32)->unique();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('incident_type', 120);
            $table->string('zone', 120);
            $table->string('specific_location', 180)->nullable();
            $table->dateTime('incident_datetime');
            $table->dateTime('reported_at')->useCurrent();
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->text('description');
            $table->boolean('has_casualties')->default(false);
            $table->string('injured_person_name', 150)->nullable();
            $table->text('injury_nature')->nullable();
            $table->text('immediate_actions')->nullable();
            $table->string('status', 40)->default('new');
            $table->foreignId('assigned_officer')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_supervisor')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('response_at')->nullable();
            $table->decimal('response_minutes', 10, 2)->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('inspected_at')->nullable();
            $table->dateTime('action_started_at')->nullable();
            $table->dateTime('maintenance_referred_at')->nullable();
            $table->dateTime('verification_requested_at')->nullable();
            $table->dateTime('closed_at')->nullable();
            $table->text('closure_note')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->index(['status', 'severity'], 'idx_incident_status_severity');
            $table->index('incident_datetime', 'idx_incident_datetime');
            $table->index(['assigned_officer', 'assigned_supervisor'], 'idx_incident_assigned');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
