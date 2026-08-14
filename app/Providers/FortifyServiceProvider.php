<?php

namespace App\Providers;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /* <------------------------------------------- Login view ------------------------------/> */

        Fortify::loginView(function () {
            return view('auth.login');
        });


        /* <------------------------------------------- Username authentication ------------------------------/> */

        Fortify::authenticateUsing(function (Request $request) {
            $username = Str::lower(
                trim((string) $request->input('username'))
            );

            $user = User::query()
                ->whereRaw('LOWER(username) = ?', [$username])
                ->first();

            if (! $user) {
                return null;
            }

            if ($user->status !== AccountStatus::ACTIVE) {
                return null;
            }

            if (! Hash::check(
                (string) $request->input('password'),
                $user->password
            )) {
                return null;
            }

            return $user;
        });


        /* <------------------------------------------- Login rate limiting ------------------------------/> */

        RateLimiter::for('login', function (Request $request) {
            $username = Str::lower(
                trim((string) $request->input('username'))
            );

            return Limit::perMinute(5)->by(
                $username.'|'.$request->ip()
            );
        });
    }
}