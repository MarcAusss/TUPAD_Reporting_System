<?php

namespace Tests\Feature\Authorization;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Lgu;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(
        UserRole $role,
        ?int $lguId = null,
        AccountStatus $status = AccountStatus::ACTIVE
    ): User {
        $this->seed();

        $roleModel = Role::query()
            ->where('slug', $role->value)
            ->firstOrFail();

        return User::factory()->create([
            'role_id' => $roleModel->id,
            'lgu_id' => $lguId,

            'username' => fake()->unique()->userName(),

            'first_name' => 'Test',
            'last_name' => 'User',

            'status' => $status,

            'password' => 'SecurePassword123!',
        ]);
    }

    public function test_administrator_has_user_management_permission(): void
    {
        $user = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $this->assertTrue(
            $user->hasPermission('users.view')
        );

        $this->assertTrue(
            $user->hasPermission('users.create')
        );
    }

    public function test_project_manager_cannot_manage_users(): void
    {
        $user = $this->createUser(
            UserRole::PROJECT_MANAGER
        );

        $this->assertFalse(
            $user->hasPermission('users.view')
        );

        $this->assertFalse(
            $user->hasPermission('users.create')
        );
    }

    public function test_lgu_personnel_cannot_approve_projects(): void
    {
        $user = $this->createUser(
            UserRole::LGU_PERSONNEL
        );

        $this->assertFalse(
            $user->hasPermission('projects.approve')
        );
    }

    public function test_direct_permission_can_be_granted_to_project_manager(): void
    {
        $user = $this->createUser(
            UserRole::PROJECT_MANAGER
        );

        $permission = Permission::query()
            ->where('slug', 'projects.approve')
            ->firstOrFail();

        $this->assertFalse(
            $user->hasPermission('projects.approve')
        );

        $user->directPermissions()->attach(
            $permission->id
        );

        $this->assertTrue(
            $user->hasPermission('projects.approve')
        );
    }

    public function test_inactive_user_cannot_use_permissions(): void
    {
        $user = $this->createUser(
            UserRole::ADMINISTRATOR,
            status: AccountStatus::INACTIVE
        );

        $this->assertFalse(
            $user->hasPermission('dashboard.view')
        );

        $this->assertFalse(
            $user->hasPermission('users.view')
        );
    }

    public function test_lgu_personnel_can_access_only_their_assigned_lgu(): void
    {
        $this->seed();

        $assignedLgu = Lgu::query()
            ->firstOrFail();

        $otherLgu = Lgu::query()->create([
            'province_id' => $assignedLgu->province_id,
            'district_id' => $assignedLgu->district_id,
            'code' => 'DEV-LGU-OTHER',
            'name' => 'Other Sample Municipality',
            'type' => 'Municipality',
            'is_active' => true,
        ]);

        $user = $this->createUser(
            UserRole::LGU_PERSONNEL,
            $assignedLgu->id
        );

        $this->assertTrue(
            $user->canAccessLgu(
                $assignedLgu->id
            )
        );

        $this->assertFalse(
            $user->canAccessLgu(
                $otherLgu->id
            )
        );
    }

    public function test_administrator_can_access_any_lgu(): void
    {
        $this->seed();

        $lgu = Lgu::query()->firstOrFail();

        $user = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $this->assertTrue(
            $user->canAccessLgu(
                $lgu->id
            )
        );
    }

    public function test_project_manager_does_not_receive_blanket_lgu_access(): void
    {
        $this->seed();

        $lgu = Lgu::query()->firstOrFail();

        $user = $this->createUser(
            UserRole::PROJECT_MANAGER
        );

        $this->assertFalse(
            $user->canAccessLgu(
                $lgu->id
            )
        );
    }
}