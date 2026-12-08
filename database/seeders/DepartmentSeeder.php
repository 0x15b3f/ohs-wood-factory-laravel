<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

/** الأقسام السبعة كما في INSERT داخل 04_OHS_WoodFactory_Database.sql. */
class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'الإنتاج والنجارة',
            'التقطيع والنشر',
            'الصنفرة والتشطيب',
            'التخزين والمخازن',
            'الصيانة',
            'الإدارة',
            'السلامة والصحة المهنية',
        ];

        foreach ($departments as $name) {
            Department::query()->firstOrCreate(['department_name' => $name]);
        }
    }
}
