<?php

namespace Database\Seeders;

use App\Models\Blgu;
use App\Models\District;
use App\Models\Lgu;
use App\Models\Office;
use App\Models\Province;
use Illuminate\Database\Seeder;

class DevelopmentMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $office = Office::updateOrCreate(
            ['code' => 'DEV-RO'],
            [
                'name' => 'Development Regional Office',
                'short_name' => 'DEV-RO',
                'office_type' => 'Regional Office',
                'address' => 'Development Data Only',
                'is_active' => true,
            ]
        );

        $province = Province::updateOrCreate(
            ['code' => 'DEV-PROV'],
            [
                'name' => 'Sample Province',
                'is_active' => true,
            ]
        );

        $district = District::updateOrCreate(
            [
                'province_id' => $province->id,
                'code' => 'DEV-D1',
            ],
            [
                'name' => 'Sample District 1',
                'is_active' => true,
            ]
        );

        $lgu = Lgu::updateOrCreate(
            [
                'province_id' => $province->id,
                'code' => 'DEV-LGU',
            ],
            [
                'district_id' => $district->id,
                'name' => 'Sample Municipality',
                'type' => 'Municipality',
                'is_active' => true,
            ]
        );

        Blgu::updateOrCreate(
            [
                'lgu_id' => $lgu->id,
                'code' => 'DEV-BRGY',
            ],
            [
                'name' => 'Sample Barangay',
                'is_active' => true,
            ]
        );
    }
}