<?php

namespace Database\Seeders;

use App\Models\EmergencyContact;
use Illuminate\Database\Seeder;

class EmergencyContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            ['contact_name' => 'الإسعاف', 'contact_type' => 'إسعاف', 'phone_number' => '123', 'sort_order' => 1],
            ['contact_name' => 'الحماية المدنية', 'contact_type' => 'حريق', 'phone_number' => '180', 'sort_order' => 2],
            ['contact_name' => 'الشرطة', 'contact_type' => 'شرطة', 'phone_number' => '122', 'sort_order' => 3],
        ];

        foreach ($contacts as $contact) {
            EmergencyContact::query()->firstOrCreate(
                ['phone_number' => $contact['phone_number']],
                $contact + ['is_active' => true]
            );
        }
    }
}
