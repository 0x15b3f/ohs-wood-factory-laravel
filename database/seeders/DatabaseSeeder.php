<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            EmergencyContactSeeder::class,
            SafetyProcedureSeeder::class,
            RolePermissionSeeder::class,
            DemoUserSeeder::class,
        ]);
    }
}
