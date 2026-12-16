<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * إصلاح جدول users المستورد من ملفات SQL القديمة.
 *
 * ملف database/sql/ohs_wood_factory_mysql8.sql (وملف التصميم docs/04_OHS_WoodFactory_Database.sql)
 * اتعملوا قبل ما ميجريشن remember_token يتضاف، فجدول users اللي بيتعمل منهم ناقصه العمود ده.
 * لارافيل بيكتب في remember_token لما المستخدم يعلّم "تذكرني" وكمان عند تسجيل الخروج،
 * فالدخول كان بيفشل بـ SQLSTATE[42S22] Unknown column 'remember_token'.
 *
 * الميجريشن ده بيضيف أي عمود ناقص من الأعمدة اللي التطبيق متوقعها في users، من غير ما
 * يمسح أو يغيّر أي بيانات موجودة، وبيتشغل بأمان أكثر من مرة (كل إضافة محمية بفحص وجود العمود).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $has = fn (string $column): bool => Schema::hasColumn('users', $column);

        Schema::table('users', function (Blueprint $table) use ($has) {
            if (! $has('remember_token')) {
                $table->rememberToken();
            }

            if (! $has('full_name')) {
                $table->string('full_name', 150)->default('');
            }

            if (! $has('email')) {
                $table->string('email', 190)->nullable();
            }

            if (! $has('phone')) {
                $table->string('phone', 20)->default('');
            }

            if (! $has('password_hash')) {
                $table->string('password_hash', 255)->default('');
            }

            if (! $has('department_id')) {
                $table->unsignedBigInteger('department_id')->nullable();
            }

            if (! $has('job_title')) {
                $table->string('job_title', 120)->nullable();
            }

            if (! $has('role')) {
                $table->enum('role', ['worker', 'safety_officer', 'supervisor', 'admin'])->default('worker');
            }

            if (! $has('status')) {
                $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            }

            if (! $has('created_at')) {
                $table->timestamp('created_at')->useCurrent();
            }

            if (! $has('updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        // فهرس البحث بالدور والقسم موجود في التصميم الأصلي؛ نضيفه لو الجدول المستورد ناقصه.
        if (DB::getDriverName() === 'mysql' && ! $this->hasIndex('users', 'idx_ohs_user_role_dept')) {
            DB::statement('ALTER TABLE `users` ADD INDEX `idx_ohs_user_role_dept` (`role`, `department_id`)');
        }
    }

    /**
     * لا نحذف الأعمدة في الرجوع: بعضها قد يكون موجوداً قبل هذا الميجريشن،
     * وحذف remember_token كان هيرجّع نفس العطل. الرجوع بيتم يدوياً لو احتاج.
     */
    public function down(): void
    {
        //
    }

    private function hasIndex(string $table, string $index): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $index)
            ->exists();
    }
};
