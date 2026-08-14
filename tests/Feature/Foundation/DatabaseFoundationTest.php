<?php

namespace Tests\Feature\Foundation;

use App\Enums\UserRole;
use App\Models\Blgu;
use App\Models\District;
use App\Models\Lgu;
use App\Models\Office;
use App\Models\Permission;
use App\Models\Province;
use App\Models\Role;
use App\Models\SystemSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_roles_are_seeded(): void
    {
        $this->seed();

        $this->assertDatabaseHas('roles', [
            'slug' => UserRole::ADMINISTRATOR->value,
        ]);

        $this->assertDatabaseHas('roles', [
            'slug' => UserRole::PROJECT_MANAGER->value,
        ]);

        $this->assertDatabaseHas('roles', [
            'slug' => UserRole::LGU_PERSONNEL->value,
        ]);
    }

    public function test_administrator_has_all_seeded_permissions(): void
    {
        $this->seed();

        $administrator = Role::query()
            ->where('slug', UserRole::ADMINISTRATOR->value)
            ->firstOrFail();

        $this->assertSame(
            Permission::query()->count(),
            $administrator->permissions()->count()
        );
    }

    public function test_lgu_personnel_does_not_receive_approval_permission_by_default(): void
    {
        $this->seed();

        $role = Role::query()
            ->where('slug', UserRole::LGU_PERSONNEL->value)
            ->firstOrFail();

        $this->assertFalse(
            $role->permissions()
                ->where('slug', 'projects.approve')
                ->exists()
        );
    }

    public function test_project_manager_does_not_receive_disbursement_management_permission_by_default(): void
    {
        $this->seed();

        $role = Role::query()
            ->where('slug', UserRole::PROJECT_MANAGER->value)
            ->firstOrFail();

        $this->assertFalse(
            $role->permissions()
                ->where('slug', 'disbursements.manage')
                ->exists()
        );
    }

    public function test_geographic_hierarchy_is_seeded_for_development(): void
    {
        $this->seed();

        $province = Province::query()
            ->where('code', 'DEV-PROV')
            ->firstOrFail();

        $district = District::query()
            ->where('province_id', $province->id)
            ->firstOrFail();

        $lgu = Lgu::query()
            ->where('district_id', $district->id)
            ->firstOrFail();

        $barangay = Blgu::query()
            ->where('lgu_id', $lgu->id)
            ->firstOrFail();

        $this->assertSame(
            $province->id,
            $district->province->id
        );

        $this->assertSame(
            $district->id,
            $lgu->district->id
        );

        $this->assertSame(
            $lgu->id,
            $barangay->lgu->id
        );
    }

    public function test_development_office_is_seeded(): void
    {
        $this->seed();

        $this->assertTrue(
            Office::query()
                ->where('code', 'DEV-RO')
                ->exists()
        );
    }

    public function test_required_project_settings_exist(): void
    {
        $this->seed();

        $requiredKeys = [
            'project.daily_wage',
            'project.ppe_rate_hazardous',
            'project.ppe_rate_non_hazardous',
            'project.insurance_rate',
            'project.service_fee_rate',
            'project.minimum_equity_percentage',
        ];

        foreach ($requiredKeys as $key) {
            $this->assertTrue(
                SystemSetting::query()
                    ->where('key', $key)
                    ->exists(),
                "Missing system setting: {$key}"
            );
        }
    }
}