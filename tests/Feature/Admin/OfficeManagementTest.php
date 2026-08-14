<?php

namespace Tests\Feature\Admin;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function administrator(): User
    {
        $this->seed();

        /** @var User $user */
        $user = User::factory()->create([
            'office_id' => Office::query()
                ->firstOrFail()
                ->id,

            'role_id' => Role::query()
                ->where(
                    'slug',
                    UserRole::ADMINISTRATOR->value
                )
                ->firstOrFail()
                ->id,

            'username' => 'office.admin.test',

            'first_name' => 'Office',
            'last_name' => 'Administrator',

            'position' => 'System Administrator',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        return $user;
    }

    protected function projectManager(): User
    {
        $this->seed();

        /** @var User $user */
        $user = User::factory()->create([
            'office_id' => Office::query()
                ->firstOrFail()
                ->id,

            'role_id' => Role::query()
                ->where(
                    'slug',
                    UserRole::PROJECT_MANAGER->value
                )
                ->firstOrFail()
                ->id,

            'username' => 'office.pm.test',

            'first_name' => 'Project',
            'last_name' => 'Manager',

            'position' => 'Project Manager',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        return $user;
    }

    public function test_administrator_can_view_office_management(): void
    {
        $admin = $this->administrator();

        $this
            ->actingAs($admin)
            ->get(route('admin.offices.index'))
            ->assertOk()
            ->assertSee('Office Management');
    }

    public function test_project_manager_can_view_office_management(): void
    {
        $user = $this->projectManager();

        $this
            ->actingAs($user)
            ->get(route('admin.offices.index'))
            ->assertOk()
            ->assertSee('Office Management');
    }

    public function test_project_manager_cannot_create_office(): void
    {
        $user = $this->projectManager();

        $this
            ->actingAs($user)
            ->get(route('admin.offices.create'))
            ->assertForbidden();
    }

    public function test_administrator_can_create_office(): void
    {
        $admin = $this->administrator();

        $response = $this
            ->actingAs($admin)
            ->post(route('admin.offices.store'), [
                'code' => 'RO-TEST',
                'name' => 'Test Regional Office',
                'short_name' => 'RO TEST',
                'office_type' => 'Regional Office',
                'address' => 'Test Address',
                'is_active' => true,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('offices', [
            'code' => 'RO-TEST',
            'name' => 'Test Regional Office',
            'is_active' => true,
        ]);
    }

    public function test_office_code_must_be_unique(): void
    {
        $admin = $this->administrator();

        $existing = Office::query()
            ->firstOrFail();

        $this
            ->actingAs($admin)
            ->from(route('admin.offices.create'))
            ->post(route('admin.offices.store'), [
                'code' => $existing->code,
                'name' => 'Duplicate Office',
                'short_name' => null,
                'office_type' => null,
                'address' => null,
                'is_active' => true,
            ])
            ->assertRedirect(
                route('admin.offices.create')
            )
            ->assertSessionHasErrors([
                'code',
            ]);
    }

    public function test_administrator_can_update_office(): void
    {
        $admin = $this->administrator();

        $office = Office::query()->create([
            'code' => 'TEST-OFFICE',
            'name' => 'Original Office',
            'short_name' => null,
            'office_type' => 'Field Office',
            'address' => null,
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.offices.update',
                    $office
                ),
                [
                    'code' => 'TEST-OFFICE',
                    'name' => 'Updated Office',
                    'short_name' => 'UPDATED',
                    'office_type' => 'Regional Office',
                    'address' => 'Updated Address',
                    'is_active' => true,
                ]
            );

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'name' => 'Updated Office',
            'short_name' => 'UPDATED',
        ]);
    }

    public function test_office_can_be_deactivated_when_no_active_users_are_assigned(): void
    {
        $admin = $this->administrator();

        $office = Office::query()->create([
            'code' => 'EMPTY-OFFICE',
            'name' => 'Empty Office',
            'is_active' => true,
        ]);

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.offices.deactivate',
                    $office
                )
            )
            ->assertRedirect();

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'is_active' => false,
        ]);
    }

    public function test_office_with_active_users_cannot_be_deactivated(): void
    {
        $admin = $this->administrator();

        $office = Office::query()->create([
            'code' => 'USED-OFFICE',
            'name' => 'Used Office',
            'is_active' => true,
        ]);

        /** @var User $assignedUser */
        $assignedUser = User::factory()->create([
            'office_id' => $office->id,

            'role_id' => Role::query()
                ->where(
                    'slug',
                    UserRole::LGU_PERSONNEL->value
                )
                ->firstOrFail()
                ->id,

            'username' => 'assigned.office.user',

            'first_name' => 'Assigned',
            'last_name' => 'User',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.offices.deactivate',
                    $office
                )
            )
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'is_active' => true,
        ]);
    }

    public function test_unused_office_can_be_soft_deleted(): void
    {
        $admin = $this->administrator();

        $office = Office::query()->create([
            'code' => 'DELETE-OFFICE',
            'name' => 'Delete Office',
            'is_active' => false,
        ]);

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.offices.destroy',
                    $office
                )
            )
            ->assertRedirect(
                route('admin.offices.index')
            );

        $this->assertSoftDeleted('offices', [
            'id' => $office->id,
        ]);
    }

    public function test_office_with_users_cannot_be_deleted(): void
    {
        $admin = $this->administrator();

        $office = Office::query()->create([
            'code' => 'PROTECTED-OFFICE',
            'name' => 'Protected Office',
            'is_active' => true,
        ]);

        /** @var User $user */
        $user = User::factory()->create([
            'office_id' => $office->id,

            'role_id' => Role::query()
                ->where(
                    'slug',
                    UserRole::LGU_PERSONNEL->value
                )
                ->firstOrFail()
                ->id,

            'username' => 'protected.office.user',

            'first_name' => 'Protected',
            'last_name' => 'User',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.offices.destroy',
                    $office
                )
            )
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'deleted_at' => null,
        ]);
    }

    public function test_office_list_can_be_searched(): void
    {
        $admin = $this->administrator();

        Office::query()->create([
            'code' => 'SEARCH-ALPHA',
            'name' => 'Alpha Regional Office',
            'is_active' => true,
        ]);

        Office::query()->create([
            'code' => 'SEARCH-BETA',
            'name' => 'Beta Regional Office',
            'is_active' => true,
        ]);

        $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.offices.index',
                    [
                        'search' => 'Alpha Regional',
                    ]
                )
            )
            ->assertOk()
            ->assertSee('Alpha Regional Office')
            ->assertDontSee('Beta Regional Office');
    }

    public function test_office_list_can_be_filtered_by_status(): void
    {
        $admin = $this->administrator();

        Office::query()->create([
            'code' => 'OFFICE-ENABLED',
            'name' => 'Enabled Office Record',
            'is_active' => true,
        ]);

        Office::query()->create([
            'code' => 'OFFICE-DISABLED',
            'name' => 'Disabled Office Record',
            'is_active' => false,
        ]);

        $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.offices.index',
                    [
                        'status' => 'inactive',
                    ]
                )
            )
            ->assertOk()
            ->assertSee('Disabled Office Record')
            ->assertDontSee('Enabled Office Record');
    }
}
