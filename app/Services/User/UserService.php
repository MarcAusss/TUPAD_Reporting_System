<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function create(
        array $data,
        User $actor
    ): User {
        return DB::transaction(function () use ($data, $actor) {
            return User::create([
                ...$data,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
        });
    }

    public function update(
        User $user,
        array $data,
        User $actor
    ): User {
        return DB::transaction(function () use ($user, $data, $actor) {
            $user->update([
                ...$data,
                'updated_by' => $actor->id,
            ]);

            return $user->refresh();
        });
    }

    public function setStatus(
        User $user,
        string $status,
        User $actor
    ): User {
        return DB::transaction(function () use ($user, $status, $actor) {
            $user->update([
                'status' => $status,
                'updated_by' => $actor->id,
            ]);

            return $user->refresh();
        });
    }

    public function resetPassword(
        User $user,
        string $password,
        User $actor
    ): void {
        DB::transaction(function () use ($user, $password, $actor) {
            $user->update([
                'password' => $password,
                'updated_by' => $actor->id,
            ]);
        });
    }

    public function delete(
        User $user,
        User $actor
    ): void {
        DB::transaction(function () use ($user, $actor) {
            $user->forceFill([
                'updated_by' => $actor->id,
            ])->save();

            $user->delete();
        });
    }
}