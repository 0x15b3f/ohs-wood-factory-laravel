<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * حسابات تجريبية لتسجيل الدخول والتجربة فقط.
 * كلمة المرور لكل الحسابات: Ohs@2026!
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $departmentIds = Department::query()->pluck('id', 'department_name');

        $users = [
            [
                'full_name' => 'م. أحمد حسن',
                'email' => 'safety@woodfactory.local',
                'phone' => '01000000001',
                'role' => 'safety_officer',
                'job_title' => 'مسؤول السلامة والصحة المهنية',
                'department_id' => $departmentIds['السلامة والصحة المهنية'] ?? null,
            ],
            [
                'full_name' => 'صالح محمد عبد الرحمن',
                'email' => 'worker@woodfactory.local',
                'phone' => '01000000002',
                'role' => 'worker',
                'job_title' => 'مشغل آلات ومعدات ثقيلة',
                'department_id' => $departmentIds['الإنتاج والنجارة'] ?? null,
            ],
            [
                'full_name' => 'خالد إبراهيم سعيد',
                'email' => 'supervisor@woodfactory.local',
                'phone' => '01000000003',
                'role' => 'supervisor',
                'job_title' => 'مشرف ميداني',
                'department_id' => $departmentIds['التقطيع والنشر'] ?? null,
            ],
            [
                'full_name' => 'إدارة المصنع',
                'email' => 'admin@woodfactory.local',
                'phone' => '01000000004',
                'role' => 'admin',
                'job_title' => 'مدير النظام',
                'department_id' => $departmentIds['الإدارة'] ?? null,
            ],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                $user + [
                    'password_hash' => Hash::make('Ohs@2026!'),
                    'status' => 'active',
                ]
            );
        }
    }
}
