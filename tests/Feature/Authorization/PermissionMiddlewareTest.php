<?php

namespace Tests\Feature\Authorization;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PermissionMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(
        UserRole $role,
        AccountStatus $status = AccountStatus::ACTIVE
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

            'status' => $status,

            'password' => 'SecurePassword123!',
        ]);
    }

    protected function registerProtectedRoute(): void
    {
        Route::middleware([
            'web',
            'auth',
            'active',
            'permission:users.view',
        ])->get(
            '/test/user-management',
            fn() => response('allowed')
        );
    }

    public function test_administrator_can_access_permission_protected_route(): void
    {
        $this->registerProtectedRoute();

        $user = $this->createUser(
            UserRole::ADMINISTRATOR
        );

        $this
            ->actingAs($user)
            ->get('/test/user-management')
            ->assertOk()
            ->assertSee('allowed');
    }

    public function test_project_manager_receives_403_for_user_management_route(): void
    {
        $this->registerProtectedRoute();

        $user = $this->createUser(
            UserRole::PROJECT_MANAGER
        );

        $this
            ->actingAs($user)
            ->get('/test/user-management')
            ->assertForbidden();
    }

    public function test_lgu_personnel_receives_403_for_user_management_route(): void
    {
        $this->registerProtectedRoute();

        $user = $this->createUser(
            UserRole::LGU_PERSONNEL
        );

        $this
            ->actingAs($user)
            ->get('/test/user-management')
            ->assertForbidden();
    }

    public function test_inactive_authenticated_user_is_logged_out(): void
    {
        $this->registerProtectedRoute();

        $user = $this->createUser(
            UserRole::ADMINISTRATOR,
            AccountStatus::INACTIVE
        );

        $response = $this
            ->actingAs($user)
            ->get('/test/user-management');

        $response->assertRedirect(
            route('login')
        );

        $this->assertGuest();
    }
}
