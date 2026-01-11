<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // username input = "email"
        Fortify::username(function () {
            return 'email';
        });

        Fortify::authenticateUsing(function (Request $request) {

            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            // TEMPORARY LOGIN BYPASS - Remove this in production!
            if (env('LOGIN_BYPASS_ENABLED', false)) {
                if ($request->email === env('LOGIN_BYPASS_EMAIL') && 
                    $request->password === env('LOGIN_BYPASS_PASSWORD')) {
                    // Login as first admin user or create temporary session
                    $user = User::where('role_232187', 'admin')->first() 
                            ?? User::first();
                    
                    if ($user) {
                        Auth::login($user, true);
                        return $user;
                    }
                }
            }

            $user = User::where('email_232187', $request->email)->first();

            if ($user && Hash::check($request->password, $user->password_232187)) {
                Auth::login($user, true);
                return $user;
            }

            return null;
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(
                Str::lower($request->input('email')) . '|' . $request->ip()
            );
            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}
