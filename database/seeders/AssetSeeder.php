<?php

namespace Database\Seeders;

use App\Enums\AssetStatusEnum;
use App\Enums\AssetTypeEnum;
use App\Models\Asset;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Asset::create([
            'asset_number' => 'A001',
            'type' => AssetTypeEnum::MONITOR,
            'status' => AssetStatusEnum::ASSIGNED,
            'staff_id'=>'1',
            'assigned_date' => '2025-08-20',
            'purchased_date' => '2025-08-01',
        ]);

        Asset::create([
            'asset_number' => 'A002',
            'type' => AssetTypeEnum::CPU,
            'status' => AssetStatusEnum::NOTASSIGNED,
            'purchased_date' => '2025-07-15',
        ]);

        Asset::create([
            'asset_number' => 'A003',
            'type' => AssetTypeEnum::KEYBOARD,
            'status' => AssetStatusEnum::DISCARDED,
            'purchased_date' => '2025-07-10',
            'discarded_date' => '2025-08-10',
        ]);
    }
}
