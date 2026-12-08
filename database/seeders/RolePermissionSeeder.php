<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use Illuminate\Database\Seeder;

/** مصفوفة الأدوار والصلاحيات كما في 04_OHS_WoodFactory_Database.sql. */
class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $matrix = [
            'worker' => [
                'incident.create' => true,
                'incident.view_own' => true,
                'incident.add_comment' => true,
                'incident.change_status' => false,
                'incident.close' => false,
                'users.manage' => false,
            ],
            'safety_officer' => [
                'incident.view_all' => true,
                'incident.accept' => true,
                'incident.inspect' => true,
                'incident.manage_action' => true,
                'incident.refer_maintenance' => true,
                'incident.verify' => true,
                'incident.close' => true,
                'emergency_contacts.manage' => true,
                'procedures.manage' => true,
            ],
            'supervisor' => [
                'incident.view_department' => true,
                'incident.add_field_note' => true,
                'safety_alert.create' => true,
                'incident.close' => false,
                'incident.change_status' => false,
            ],
            'admin' => [
                'reports.view_all' => true,
                'users.manage' => true,
                'permissions.view' => true,
                'incident.view_all' => true,
                'incident.change_operational_status' => false,
                'incident.close' => false,
            ],
        ];

        foreach ($matrix as $role => $permissions) {
            foreach ($permissions as $code => $allowed) {
                RolePermission::query()->updateOrCreate(
                    ['role' => $role, 'permission_code' => $code],
                    ['is_allowed' => $allowed]
                );
            }
        }
    }
}
