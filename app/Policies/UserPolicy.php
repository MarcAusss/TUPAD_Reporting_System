<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('users.view');
    }

    public function view(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasPermission('users.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('users.create');
    }

    public function update(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasPermission('users.update');
    }

    public function delete(
        User $user,
        User $targetUser
    ): bool {
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $user->hasPermission('users.delete');
    }

    public function restore(
        User $user,
        User $targetUser
    ): bool {
        return false;
    }

    public function forceDelete(
        User $user,
        User $targetUser
    ): bool {
        return false;
    }

    public function deactivate(
        User $user,
        User $targetUser
    ): bool {
        if ($user->id === $targetUser->id) {
            return false;
        }

        return $user->hasPermission(
            'users.deactivate'
        );
    }

    public function resetPassword(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasPermission(
            'users.reset-password'
        );
    }
}
