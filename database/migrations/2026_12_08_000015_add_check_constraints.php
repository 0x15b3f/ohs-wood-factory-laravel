<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * قيود CHECK موجودة في ملف 04_OHS_WoodFactory_Database.sql الأصلي.
 * Laravel لا يضيفها عبر Schema Builder، لذلك تُضاف هنا على MySQL/MariaDB فقط.
 * على SQLite يتم التحقق من القيم في طبقة التطبيق (Form Requests / Models).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE incidents ADD CONSTRAINT chk_incident_response_minutes CHECK (response_minutes IS NULL OR response_minutes >= 0)');
        DB::statement('ALTER TABLE risk_assessments ADD CONSTRAINT chk_risk_probability CHECK (probability BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE risk_assessments ADD CONSTRAINT chk_risk_impact CHECK (impact BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE safety_inspections ADD CONSTRAINT chk_safety_score CHECK (score IS NULL OR score BETWEEN 0 AND 100)');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE incidents DROP CONSTRAINT chk_incident_response_minutes');
        DB::statement('ALTER TABLE risk_assessments DROP CONSTRAINT chk_risk_probability');
        DB::statement('ALTER TABLE risk_assessments DROP CONSTRAINT chk_risk_impact');
        DB::statement('ALTER TABLE safety_inspections DROP CONSTRAINT chk_safety_score');
    }
};
