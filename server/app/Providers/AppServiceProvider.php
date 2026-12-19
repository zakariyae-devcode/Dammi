<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;


class AppServiceProvider extends ServiceProvider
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
        ResetPassword::createUrlUsing(function($user,string $token){
            $frontendUrl = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:3000')), '/');

            return $frontendUrl . '/reset-password?' . http_build_query([
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ]);
        });
        
        RateLimiter::for('forgot-password', function (Request $request) {
            $email = strtolower((string) $request->input('email', ''));

            return [
                Limit::perMinute(5)->by($email . '|' . $request->ip()),
                Limit::perHour(15)->by('forgot-ip:' . $request->ip()),
            ];
        });

        RateLimiter::for('reset-password', function (Request $request) {
            $email = strtolower((string) $request->input('email', ''));

            return [
                Limit::perMinute(5)->by($email . '|' . $request->ip()),
            ];
        });



        RateLimiter::for('blood-requests-daily', function (Request $request) {
        $key = $request->user()?->id ?? $request->ip();

        return Limit::perDay(8)
            ->by($key)
            ->response(function (Request $request, array $headers) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You can only create 5 blood requests per day',
                ], 429, $headers);
            });
        });
    }
}
