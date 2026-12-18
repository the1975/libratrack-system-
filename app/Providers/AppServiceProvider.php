<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('attendance-scan', function (Request $request) {
            $deviceCode = strtoupper(trim((string) $request->input('device_code', 'unknown')));

            return Limit::perMinute(120)->by($deviceCode.'|'.$request->ip());
        });
    }
}
