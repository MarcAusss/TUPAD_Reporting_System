<?php

namespace Tests\Feature\Admin;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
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

            'username' => 'admin.test',

            'first_name' => 'Admin',
            'middle_name' => null,
            'last_name' => 'Tester',

            'position' => 'System Administrator',

            'email' => 'admin.test@example.test',

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        return $user;
    }

    protected function createUserWithRole(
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
                ->where(
                    'slug',
                    $role->value
                )
                ->firstOrFail()
                ->id,

            'username' => $username,

            'first_name' => 'Test',
            'middle_name' => null,
            'last_name' => 'User',

            'position' => 'Test Position',

            'email' => null,

            'status' => AccountStatus::ACTIVE,

            'password' => 'SecurePassword123!',
        ]);

        return $user;
    }

    public function test_administrator_can_view_user_management(): void
    {
        $admin = $this->administrator();

        $this
            ->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('User Management');
    }

    public function test_project_manager_cannot_access_user_management(): void
    {
        $projectManager = $this->createUserWithRole(
            UserRole::PROJECT_MANAGER,
            'pm.test'
        );

        $this
            ->actingAs($projectManager)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_lgu_personnel_cannot_access_user_management(): void
    {
        $lguPersonnel = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'lgu.personnel.test'
        );

        $this
            ->actingAs($lguPersonnel)
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_open_create_user_page(): void
    {
        $admin = $this->administrator();

        $this
            ->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Create User Account');
    }

    public function test_administrator_can_create_user(): void
    {
        $admin = $this->administrator();

        $office = Office::query()
            ->firstOrFail();

        $role = Role::query()
            ->where(
                'slug',
                UserRole::LGU_PERSONNEL->value
            )
            ->firstOrFail();

        $response = $this
            ->actingAs($admin)
            ->post(route('admin.users.store'), [
                'office_id' => $office->id,
                'role_id' => $role->id,

                'province_id' => null,
                'district_id' => null,
                'lgu_id' => null,

                'first_name' => 'Juan',
                'middle_name' => null,
                'last_name' => 'Dela Cruz',

                'position' => 'TUPAD Coordinator',

                'username' => 'juan.delacruz',
                'email' => 'juan@example.test',

                'password' => 'StrongPassword123!',
                'password_confirmation' => 'StrongPassword123!',

                'status' => AccountStatus::ACTIVE->value,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'username' => 'juan.delacruz',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'status' => AccountStatus::ACTIVE->value,
        ]);
    }

    public function test_user_creation_requires_unique_username(): void
    {
        $admin = $this->administrator();

        $existingUser = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'duplicate.username'
        );

        $office = Office::query()
            ->firstOrFail();

        $role = Role::query()
            ->where(
                'slug',
                UserRole::LGU_PERSONNEL->value
            )
            ->firstOrFail();

        $response = $this
            ->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'office_id' => $office->id,
                'role_id' => $role->id,

                'province_id' => null,
                'district_id' => null,
                'lgu_id' => null,

                'first_name' => 'Duplicate',
                'middle_name' => null,
                'last_name' => 'User',

                'position' => 'TUPAD Coordinator',

                'username' => $existingUser->username,
                'email' => 'duplicate@example.test',

                'password' => 'StrongPassword123!',
                'password_confirmation' => 'StrongPassword123!',

                'status' => AccountStatus::ACTIVE->value,
            ]);

        $response
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors([
                'username',
            ]);
    }

    public function test_administrator_can_open_edit_user_page(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'edit.test'
        );

        $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.users.edit',
                    $target
                )
            )
            ->assertOk()
            ->assertSee('Edit User Account')
            ->assertSee($target->username);
    }

    public function test_administrator_can_update_user(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'update.test'
        );

        $office = Office::query()
            ->firstOrFail();

        $role = Role::query()
            ->where(
                'slug',
                UserRole::LGU_PERSONNEL->value
            )
            ->firstOrFail();

        $response = $this
            ->actingAs($admin)
            ->put(
                route(
                    'admin.users.update',
                    $target
                ),
                [
                    'office_id' => $office->id,
                    'role_id' => $role->id,

                    'province_id' => null,
                    'district_id' => null,
                    'lgu_id' => null,

                    'first_name' => 'Updated',
                    'middle_name' => null,
                    'last_name' => 'Personnel',

                    'position' => 'Updated Position',

                    'username' => 'updated.user',
                    'email' => 'updated@example.test',

                    'status' => AccountStatus::ACTIVE->value,
                ]
            );

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'first_name' => 'Updated',
            'last_name' => 'Personnel',
            'position' => 'Updated Position',
            'username' => 'updated.user',
            'email' => 'updated@example.test',
        ]);
    }

    public function test_administrator_cannot_deactivate_self(): void
    {
        $admin = $this->administrator();

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.users.deactivate',
                    $admin
                )
            )
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'status' => AccountStatus::ACTIVE->value,
        ]);
    }

    public function test_administrator_can_deactivate_other_user(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'deactivate.test'
        );

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.users.deactivate',
                    $target
                )
            )
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'status' => AccountStatus::INACTIVE->value,
        ]);
    }

    public function test_administrator_can_activate_inactive_user(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'activate.test'
        );

        $target->update([
            'status' => AccountStatus::INACTIVE,
        ]);

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.users.activate',
                    $target
                )
            )
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
            'status' => AccountStatus::ACTIVE->value,
        ]);
    }

    public function test_administrator_can_reset_user_password(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'password.test'
        );

        $this
            ->actingAs($admin)
            ->patch(
                route(
                    'admin.users.password.reset',
                    $target
                ),
                [
                    'password' => 'NewSecurePassword123!',
                    'password_confirmation' => 'NewSecurePassword123!',
                ]
            )
            ->assertRedirect();

        $target->refresh();

        $this->assertTrue(
            password_verify(
                'NewSecurePassword123!',
                $target->password
            )
        );
    }

    public function test_administrator_cannot_delete_self(): void
    {
        $admin = $this->administrator();

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.users.destroy',
                    $admin
                )
            )
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
        ]);
    }

    public function test_user_is_soft_deleted(): void
    {
        $admin = $this->administrator();

        $target = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'remove.test'
        );

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.users.destroy',
                    $target
                )
            )
            ->assertRedirect(
                route('admin.users.index')
            );

        $this->assertSoftDeleted(
            'users',
            [
                'id' => $target->id,
            ]
        );
    }

    public function test_user_list_can_be_filtered_by_status(): void
    {
        $admin = $this->administrator();

        $activeUser = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'enabled.account.test'
        );

        $inactiveUser = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'disabled.account.test'
        );

        $inactiveUser->update([
            'status' => AccountStatus::INACTIVE,
        ]);

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.users.index',
                    [
                        'status' => AccountStatus::INACTIVE->value,
                    ]
                )
            );

        $response
            ->assertOk()
            ->assertSee('disabled.account.test')
            ->assertDontSee('enabled.account.test');
    }
    public function test_user_list_can_be_searched_by_username(): void
    {
        $admin = $this->administrator();

        $matchingUser = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'searchable.account'
        );

        $otherUser = $this->createUserWithRole(
            UserRole::LGU_PERSONNEL,
            'different.account'
        );

        $response = $this
            ->actingAs($admin)
            ->get(
                route(
                    'admin.users.index',
                    [
                        'search' => 'searchable.account',
                    ]
                )
            );

        $response
            ->assertOk()
            ->assertSee($matchingUser->username)
            ->assertDontSee($otherUser->username);
    }
}
