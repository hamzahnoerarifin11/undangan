<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request): Limit {
            $email = Str::lower((string) $request->input('email', ''));
            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });

        RateLimiter::for('rsvp', function (Request $request): Limit {
            return Limit::perMinute(6)->by((string) $request->ip());
        });

        RateLimiter::for('wishes', function (Request $request): Limit {
            return Limit::perMinute(8)->by((string) $request->ip());
        });
    }
}
