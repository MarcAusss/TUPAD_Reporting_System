<?php

namespace Tests\Feature\Auth;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser(
        AccountStatus $status = AccountStatus::ACTIVE
    ): User {
        $this->seed();

        return User::factory()->create([
            'office_id' => Office::query()->firstOrFail()->id,

            'role_id' => Role::query()
                ->where('slug', UserRole::ADMINISTRATOR->value)
                ->firstOrFail()
                ->id,

            'username' => 'test.user',

            'first_name' => 'Test',
            'last_name' => 'User',

            'status' => $status,

            'password' => 'SecurePassword123!',
        ]);
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_active_user_can_authenticate_with_username(): void
    {
        $user = $this->createUser();

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'SecurePassword123!',
        ]);

        $this->assertAuthenticatedAs($user);

        $response->assertRedirect('/dashboard');
    }

    public function test_invalid_password_is_rejected(): void
    {
        $user = $this->createUser();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'incorrect-password',
        ]);

        $this->assertGuest();
    }

    public function test_inactive_account_cannot_authenticate(): void
    {
        $user = $this->createUser(
            AccountStatus::INACTIVE
        );

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'SecurePassword123!',
        ]);

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = $this->createUser();

        $response = $this
            ->actingAs($user)
            ->post('/logout');

        $this->assertGuest();

        $response->assertRedirect('/');
    }

    public function test_successful_login_updates_last_login_information(): void
    {
        $user = $this->createUser();

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'SecurePassword123!',
        ]);

        $user->refresh();

        $this->assertNotNull(
            $user->last_login_at
        );
    }
}