<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'group' => 'system',
                'key' => 'system.name',
                'value' => 'TUPAD Reporting and Project Monitoring System',
                'type' => 'string',
                'description' => 'Official system display name.',
                'is_public' => true,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.daily_wage',
                'value' => null,
                'type' => 'decimal',
                'description' => 'Applicable daily wage rate. Must be configured before project cost processing.',
                'is_public' => false,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.ppe_rate_hazardous',
                'value' => null,
                'type' => 'decimal',
                'description' => 'PPE rate per beneficiary for hazardous projects.',
                'is_public' => false,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.ppe_rate_non_hazardous',
                'value' => null,
                'type' => 'decimal',
                'description' => 'PPE rate per beneficiary for non-hazardous projects.',
                'is_public' => false,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.insurance_rate',
                'value' => '50.00',
                'type' => 'decimal',
                'description' => 'GPAI insurance amount per beneficiary.',
                'is_public' => false,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.service_fee_rate',
                'value' => '20.00',
                'type' => 'decimal',
                'description' => 'Service fee rate per beneficiary for applicable implementation modes.',
                'is_public' => false,
            ],

            [
                'group' => 'project_cost',
                'key' => 'project.minimum_equity_percentage',
                'value' => '20.00',
                'type' => 'percentage',
                'description' => 'Minimum required proponent equity percentage.',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    ...$setting,
                    'is_active' => true,
                ]
            );
        }
    }
}