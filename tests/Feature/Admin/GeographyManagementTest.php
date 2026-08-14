<?php

namespace Tests\Feature\Admin;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Blgu;
use App\Models\District;
use App\Models\Lgu;
use App\Models\Office;
use App\Models\Province;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeographyManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function userWithRole(
        UserRole $role,
        string $username
    ): User {
        $this->seed();

        /** @var User $user */
        $user = User::factory()->create([
            'office_id' => Office::query()
                ->firstOrFail()
                ->id,

            'role_id' => Role::query()
                ->where('slug', $role->value)
                ->firstOrFail()
                ->id,

            'username' => $username,

            'first_name' => 'Test',
            'last_name' => 'User',

            'position' => 'Test Position',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        return $user;
    }

    public function test_administrator_can_view_geography_management(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin'
        );

        $this
            ->actingAs($admin)
            ->get(route('admin.geography.index'))
            ->assertOk()
            ->assertSee('Geographic Management');
    }

    public function test_project_manager_can_view_geography_management(): void
    {
        $user = $this->userWithRole(
            UserRole::PROJECT_MANAGER,
            'geo.pm'
        );

        $this
            ->actingAs($user)
            ->get(route('admin.geography.index'))
            ->assertOk();
    }

    public function test_lgu_personnel_can_view_geography_management(): void
    {
        $user = $this->userWithRole(
            UserRole::LGU_PERSONNEL,
            'geo.lgu'
        );

        $this
            ->actingAs($user)
            ->get(route('admin.geography.index'))
            ->assertOk();
    }

    public function test_project_manager_cannot_create_province(): void
    {
        $user = $this->userWithRole(
            UserRole::PROJECT_MANAGER,
            'geo.pm.manage'
        );

        $this
            ->actingAs($user)
            ->post(
                route('admin.geography.provinces.store'),
                [
                    'code' => 'NEW-PROV',
                    'name' => 'New Province',
                    'is_active' => true,
                ]
            )
            ->assertForbidden();
    }

    public function test_administrator_can_create_province(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.create'
        );

        $this
            ->actingAs($admin)
            ->post(
                route('admin.geography.provinces.store'),
                [
                    'code' => 'PROV-TEST',
                    'name' => 'Test Province',
                    'is_active' => true,
                ]
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('provinces', [
            'code' => 'PROV-TEST',
            'name' => 'Test Province',
        ]);
    }

    public function test_administrator_can_create_district(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.district'
        );

        $province = Province::query()
            ->firstOrFail();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.geography.districts.store'),
                [
                    'province_id' => $province->id,
                    'code' => 'D-TEST',
                    'name' => 'Test District',
                    'is_active' => true,
                ]
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('districts', [
            'province_id' => $province->id,
            'code' => 'D-TEST',
        ]);
    }

    public function test_lgu_district_must_belong_to_selected_province(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.validation'
        );

        $provinceA = Province::query()
            ->firstOrFail();

        $provinceB = Province::query()->create([
            'code' => 'PROV-B',
            'name' => 'Province B',
            'is_active' => true,
        ]);

        $district = District::query()->create([
            'province_id' => $provinceA->id,
            'code' => 'DIST-A',
            'name' => 'District A',
            'is_active' => true,
        ]);

        $this
            ->actingAs($admin)
            ->post(
                route('admin.geography.lgus.store'),
                [
                    'province_id' => $provinceB->id,
                    'district_id' => $district->id,
                    'code' => 'LGU-X',
                    'name' => 'LGU X',
                    'type' => 'Municipality',
                    'is_active' => true,
                ]
            )
            ->assertSessionHasErrors('district_id');

        $this->assertDatabaseMissing('lgus', [
            'code' => 'LGU-X',
        ]);
    }

    public function test_administrator_can_create_lgu(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.lgu'
        );

        $province = Province::query()
            ->firstOrFail();

        $district = District::query()
            ->where('province_id', $province->id)
            ->first();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.geography.lgus.store'),
                [
                    'province_id' => $province->id,
                    'district_id' => $district?->id,
                    'code' => 'LGU-TEST-2',
                    'name' => 'Test LGU Two',
                    'type' => 'Municipality',
                    'is_active' => true,
                ]
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('lgus', [
            'province_id' => $province->id,
            'code' => 'LGU-TEST-2',
        ]);
    }

    public function test_administrator_can_create_blgu(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.blgu'
        );

        $lgu = Lgu::query()
            ->firstOrFail();

        $this
            ->actingAs($admin)
            ->post(
                route('admin.geography.blgus.store'),
                [
                    'lgu_id' => $lgu->id,
                    'code' => 'BRGY-TEST',
                    'name' => 'Barangay Test',
                    'is_active' => true,
                ]
            )
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('blgus', [
            'lgu_id' => $lgu->id,
            'code' => 'BRGY-TEST',
        ]);
    }

    public function test_province_with_dependents_cannot_be_deleted(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.delete.prov'
        );

        $province = Province::query()
            ->firstOrFail();

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.geography.provinces.destroy',
                    $province
                )
            )
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('provinces', [
            'id' => $province->id,
            'deleted_at' => null,
        ]);
    }

    public function test_unused_blgu_can_be_soft_deleted(): void
    {
        $admin = $this->userWithRole(
            UserRole::ADMINISTRATOR,
            'geo.admin.delete.blgu'
        );

        $lgu = Lgu::query()
            ->firstOrFail();

        $blgu = Blgu::query()->create([
            'lgu_id' => $lgu->id,
            'code' => 'DELETE-BRGY',
            'name' => 'Delete Barangay',
            'is_active' => false,
        ]);

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.geography.blgus.destroy',
                    $blgu
                )
            )
            ->assertRedirect();

        $this->assertSoftDeleted('blgus', [
            'id' => $blgu->id,
        ]);
    }
}