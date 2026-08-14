<?php

namespace Tests\Feature\Authorization;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;
use App\Enums\AccountStatus;

class UserPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(
        UserRole $role
    ): User {
        $this->seed();

        $roleModel = Role::query()
            ->where('slug', $role->value)
            ->firstOrFail();

        return User::factory()->create([
            'role_id' => $roleModel->id,

            'username' => fake()->unique()->userName(),

            'first_name' => 'Test',
            'last_name' => 'User',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);
    }

    public function test_administrator_can_view_user_management(): void
    {
        $administrator = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $this->assertTrue(
            Gate::forUser($administrator)
                ->allows('viewAny', User::class)
        );
    }

    public function test_project_manager_cannot_view_user_management(): void
    {
        $projectManager = $this->createUser(
            UserRole::PROJECT_MANAGER
        );

        $this->assertFalse(
            Gate::forUser($projectManager)
                ->allows('viewAny', User::class)
        );
    }

    public function test_administrator_cannot_delete_self(): void
    {
        $administrator = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $this->assertFalse(
            Gate::forUser($administrator)
                ->allows(
                    'delete',
                    $administrator
                )
        );
    }

    public function test_administrator_can_delete_another_user(): void
    {
        $administrator = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $target = $this->createUser(
            UserRole::LGU_PERSONNEL
        );

        $this->assertTrue(
            Gate::forUser($administrator)
                ->allows(
                    'delete',
                    $target
                )
        );
    }
}
