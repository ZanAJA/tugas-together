<?php

namespace App\Providers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (str_starts_with(config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        app('router')->matched(function (\Illuminate\Routing\Events\RouteMatched $event) {
            $request = $event->request;
            Log::channel('single')->info('REQUEST', [
                'ip'     => $request->header('X-Forwarded-For') ?? $request->ip(),
                'method' => $request->method(),
                'url'    => $request->fullUrl(),
                'agent'  => $request->userAgent(),
                'user'   => $request->user()?->email ?? 'tamu',
            ]);
        });
    }
}
