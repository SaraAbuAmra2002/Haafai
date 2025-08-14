<?php

namespace Database\Seeders;

use App\Enums\DepartmentEnum;
use App\Models\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Staff::create([
            'staff_number' => 'S001',
            'national_id' => '123456789',
            'name' => 'John Doe',
            'department' => DepartmentEnum::IT,
            'history_assignment_assets' => [
                [
                    'asset_id' => '1',
                    'date' => '2025-08-20',
                    'type' => 'assigned'
                ]
            ]
        ]);

        Staff::create([
            'staff_number' => 'S002',
            'national_id' => '987654321',
            'name' => 'Jane Smith',
            'department' => DepartmentEnum::SUPPORT,
            'history_assignment_assets' => []
        ]);

        Staff::create([
            'staff_number' => 'S003',
            'national_id' => '456123789',
            'name' => 'Ali Ahmed',
            'department' => DepartmentEnum::HR,
            'history_assignment_assets' => []
        ]);
    }
}
