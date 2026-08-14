<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\UserRole;
use App\Models\Office;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DevelopmentUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $role = Role::query()
            ->where('slug', UserRole::ADMINISTRATOR->value)
            ->firstOrFail();

        $office = Office::query()
            ->where('code', 'DEV-RO')
            ->firstOrFail();

        User::updateOrCreate(
            [
                'username' => 'admin',
            ],
            [
                'name' => null,
                'office_id' => $office->id,
                'role_id' => $role->id,

                'first_name' => 'System',
                'middle_name' => null,
                'last_name' => 'Administrator',

                'position' => 'System Administrator',

                'email' => null,

                'password' => 'ChangeMe123!',

                'status' => AccountStatus::ACTIVE,
            ]
        );
    }
}