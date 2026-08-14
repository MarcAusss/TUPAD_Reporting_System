<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware([
    'auth',
    'active',
])->group(function () {
    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )
        ->middleware('permission:dashboard.view')
        ->name('dashboard');

    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get(
                '/users',
                [UserController::class, 'index']
            )
                ->middleware('permission:users.view')
                ->name('users.index');

            Route::get(
                '/users/create',
                [UserController::class, 'create']
            )
                ->middleware('permission:users.create')
                ->name('users.create');

            Route::post(
                '/users',
                [UserController::class, 'store']
            )
                ->middleware('permission:users.create')
                ->name('users.store');

            Route::get(
                '/users/{user}/edit',
                [UserController::class, 'edit']
            )
                ->middleware('permission:users.update')
                ->name('users.edit');

            Route::put(
                '/users/{user}',
                [UserController::class, 'update']
            )
                ->middleware('permission:users.update')
                ->name('users.update');

            Route::patch(
                '/users/{user}/activate',
                [UserController::class, 'activate']
            )
                ->middleware('permission:users.deactivate')
                ->name('users.activate');

            Route::patch(
                '/users/{user}/deactivate',
                [UserController::class, 'deactivate']
            )
                ->middleware('permission:users.deactivate')
                ->name('users.deactivate');

            Route::patch(
                '/users/{user}/password',
                [UserController::class, 'resetPassword']
            )
                ->middleware('permission:users.reset-password')
                ->name('users.password.reset');

            Route::delete(
                '/users/{user}',
                [UserController::class, 'destroy']
            )
                ->middleware('permission:users.delete')
                ->name('users.destroy');
        });
});
