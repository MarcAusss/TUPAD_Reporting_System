<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\Admin\GeographyController;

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

            Route::get(
                '/offices',
                [OfficeController::class, 'index']
            )
                ->middleware('permission:offices.view')
                ->name('offices.index');

            Route::get(
                '/offices/create',
                [OfficeController::class, 'create']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.create');

            Route::post(
                '/offices',
                [OfficeController::class, 'store']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.store');

            Route::get(
                '/offices/{office}/edit',
                [OfficeController::class, 'edit']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.edit');

            Route::put(
                '/offices/{office}',
                [OfficeController::class, 'update']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.update');

            Route::patch(
                '/offices/{office}/activate',
                [OfficeController::class, 'activate']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.activate');

            Route::patch(
                '/offices/{office}/deactivate',
                [OfficeController::class, 'deactivate']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.deactivate');

            Route::delete(
                '/offices/{office}',
                [OfficeController::class, 'destroy']
            )
                ->middleware('permission:offices.manage')
                ->name('offices.destroy');
            Route::get(
                '/geography',
                [GeographyController::class, 'index']
            )
                ->middleware('permission:geography.view')
                ->name('geography.index');

            Route::post(
                '/geography/provinces',
                [GeographyController::class, 'storeProvince']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.provinces.store');

            Route::put(
                '/geography/provinces/{province}',
                [GeographyController::class, 'updateProvince']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.provinces.update');

            Route::delete(
                '/geography/provinces/{province}',
                [GeographyController::class, 'destroyProvince']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.provinces.destroy');

            Route::post(
                '/geography/districts',
                [GeographyController::class, 'storeDistrict']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.districts.store');

            Route::put(
                '/geography/districts/{district}',
                [GeographyController::class, 'updateDistrict']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.districts.update');

            Route::delete(
                '/geography/districts/{district}',
                [GeographyController::class, 'destroyDistrict']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.districts.destroy');

            Route::post(
                '/geography/lgus',
                [GeographyController::class, 'storeLgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.lgus.store');

            Route::put(
                '/geography/lgus/{lgu}',
                [GeographyController::class, 'updateLgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.lgus.update');

            Route::delete(
                '/geography/lgus/{lgu}',
                [GeographyController::class, 'destroyLgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.lgus.destroy');

            Route::post(
                '/geography/blgus',
                [GeographyController::class, 'storeBlgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.blgus.store');

            Route::put(
                '/geography/blgus/{blgu}',
                [GeographyController::class, 'updateBlgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.blgus.update');

            Route::delete(
                '/geography/blgus/{blgu}',
                [GeographyController::class, 'destroyBlgu']
            )
                ->middleware('permission:geography.manage')
                ->name('geography.blgus.destroy');
        });
});
