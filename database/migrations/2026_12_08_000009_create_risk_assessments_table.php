<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->string('risk_code', 32)->unique();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('risk_source', 180);
            $table->string('location', 180);
            $table->unsignedTinyInteger('probability');
            $table->unsignedTinyInteger('impact');
            $table->unsignedSmallInteger('risk_score')->storedAs('probability * impact');
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->text('corrective_action');
            $table->date('due_date')->nullable();
            $table->enum('status', ['open', 'in_progress', 'controlled', 'closed'])->default('open');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
            $table->index(['status', 'risk_score'], 'idx_risk_status_score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
