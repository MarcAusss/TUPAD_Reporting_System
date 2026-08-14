<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'group' => 'dashboard'],

            // Users
            ['name' => 'View Users', 'slug' => 'users.view', 'group' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'group' => 'users'],
            ['name' => 'Update Users', 'slug' => 'users.update', 'group' => 'users'],
            ['name' => 'Deactivate Users', 'slug' => 'users.deactivate', 'group' => 'users'],
            ['name' => 'Delete Users', 'slug' => 'users.delete', 'group' => 'users'],
            ['name' => 'Reset User Passwords', 'slug' => 'users.reset-password', 'group' => 'users'],

            // Master data
            ['name' => 'View Offices', 'slug' => 'offices.view', 'group' => 'master-data'],
            ['name' => 'Manage Offices', 'slug' => 'offices.manage', 'group' => 'master-data'],
            ['name' => 'View Geography', 'slug' => 'geography.view', 'group' => 'master-data'],
            ['name' => 'Manage Geography', 'slug' => 'geography.manage', 'group' => 'master-data'],

            // ADL
            ['name' => 'View ADLs', 'slug' => 'adls.view', 'group' => 'adl'],
            ['name' => 'Create ADLs', 'slug' => 'adls.create', 'group' => 'adl'],
            ['name' => 'Update ADLs', 'slug' => 'adls.update', 'group' => 'adl'],
            ['name' => 'Delete ADLs', 'slug' => 'adls.delete', 'group' => 'adl'],

            // Allocations
            ['name' => 'View Allocations', 'slug' => 'allocations.view', 'group' => 'allocations'],
            ['name' => 'Create Allocations', 'slug' => 'allocations.create', 'group' => 'allocations'],
            ['name' => 'Update Allocations', 'slug' => 'allocations.update', 'group' => 'allocations'],

            // Projects
            ['name' => 'View Projects', 'slug' => 'projects.view', 'group' => 'projects'],
            ['name' => 'Create Projects', 'slug' => 'projects.create', 'group' => 'projects'],
            ['name' => 'Update Projects', 'slug' => 'projects.update', 'group' => 'projects'],
            ['name' => 'Submit Projects', 'slug' => 'projects.submit', 'group' => 'projects'],

            // Evaluation
            ['name' => 'View Evaluations', 'slug' => 'evaluations.view', 'group' => 'workflow'],
            ['name' => 'Manage Evaluations', 'slug' => 'evaluations.manage', 'group' => 'workflow'],

            // Compliance
            ['name' => 'View Compliance', 'slug' => 'compliance.view', 'group' => 'workflow'],
            ['name' => 'Submit Compliance', 'slug' => 'compliance.submit', 'group' => 'workflow'],
            ['name' => 'Resolve Compliance', 'slug' => 'compliance.resolve', 'group' => 'workflow'],

            // Approval
            ['name' => 'View Approvals', 'slug' => 'approvals.view', 'group' => 'workflow'],
            ['name' => 'Approve Projects', 'slug' => 'projects.approve', 'group' => 'workflow'],

            // Implementation
            ['name' => 'View Implementation', 'slug' => 'implementation.view', 'group' => 'implementation'],
            ['name' => 'Manage Implementation', 'slug' => 'implementation.manage', 'group' => 'implementation'],

            // Post-documentation
            ['name' => 'View Post-Documentation', 'slug' => 'post-documents.view', 'group' => 'post-documentation'],
            ['name' => 'Manage Post-Documentation', 'slug' => 'post-documents.manage', 'group' => 'post-documentation'],

            // Obligation
            ['name' => 'View Obligations', 'slug' => 'obligations.view', 'group' => 'finance'],
            ['name' => 'Manage Obligations', 'slug' => 'obligations.manage', 'group' => 'finance'],

            // Disbursement
            ['name' => 'View Disbursements', 'slug' => 'disbursements.view', 'group' => 'finance'],
            ['name' => 'Manage Disbursements', 'slug' => 'disbursements.manage', 'group' => 'finance'],

            // Payout
            ['name' => 'View Payouts', 'slug' => 'payouts.view', 'group' => 'finance'],
            ['name' => 'Manage Payouts', 'slug' => 'payouts.manage', 'group' => 'finance'],

            // Reports
            ['name' => 'View Reports', 'slug' => 'reports.view', 'group' => 'reports'],
            ['name' => 'Export Reports', 'slug' => 'reports.export', 'group' => 'reports'],

            // Audit
            ['name' => 'View Audit Logs', 'slug' => 'audit.view', 'group' => 'administration'],

            // Settings
            ['name' => 'View Settings', 'slug' => 'settings.view', 'group' => 'administration'],
            ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'group' => 'administration'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'group' => $permission['group'],
                    'is_active' => true,
                ]
            );
        }

        $administrator = Role::updateOrCreate(
            ['slug' => UserRole::ADMINISTRATOR->value],
            [
                'name' => UserRole::ADMINISTRATOR->label(),
                'description' => 'Full system administration access.',
                'is_system' => true,
                'is_active' => true,
            ]
        );

        $projectManager = Role::updateOrCreate(
            ['slug' => UserRole::PROJECT_MANAGER->value],
            [
                'name' => UserRole::PROJECT_MANAGER->label(),
                'description' => 'Manages authorized and assigned TUPAD projects.',
                'is_system' => true,
                'is_active' => true,
            ]
        );

        $lguPersonnel = Role::updateOrCreate(
            ['slug' => UserRole::LGU_PERSONNEL->value],
            [
                'name' => UserRole::LGU_PERSONNEL->label(),
                'description' => 'Restricted LGU-scoped project profiling access.',
                'is_system' => true,
                'is_active' => true,
            ]
        );

        // Administrator gets all active permissions.
        $administrator->permissions()->sync(
            Permission::query()
                ->where('is_active', true)
                ->pluck('id')
        );

        $projectManager->permissions()->sync(
            Permission::query()
                ->whereIn('slug', [
                    'dashboard.view',

                    'offices.view',
                    'geography.view',

                    'adls.view',
                    'allocations.view',

                    'projects.view',
                    'projects.create',
                    'projects.update',
                    'projects.submit',

                    'evaluations.view',

                    'compliance.view',
                    'compliance.submit',

                    'approvals.view',

                    'implementation.view',
                    'implementation.manage',

                    'post-documents.view',
                    'post-documents.manage',

                    'obligations.view',
                    'disbursements.view',
                    'payouts.view',

                    'reports.view',
                ])
                ->pluck('id')
        );

        $lguPersonnel->permissions()->sync(
            Permission::query()
                ->whereIn('slug', [
                    'dashboard.view',

                    'geography.view',

                    'adls.view',
                    'allocations.view',

                    'projects.view',
                    'projects.create',
                    'projects.update',

                    'compliance.view',
                    'compliance.submit',

                    'implementation.view',

                    'reports.view',
                ])
                ->pluck('id')
        );
    }
}