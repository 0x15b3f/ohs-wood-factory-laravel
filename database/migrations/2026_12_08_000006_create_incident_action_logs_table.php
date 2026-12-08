<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incident_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('incidents')->cascadeOnDelete();
            $table->string('action_type', 80);
            $table->text('action_description');
            $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('performed_at')->useCurrent();
            $table->index(['incident_id', 'performed_at'], 'idx_incident_action_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_action_logs');
    }
};
