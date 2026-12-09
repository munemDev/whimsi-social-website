<?php

namespace App\Providers;

use App\Models\Service;
use App\Services\Seo;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Seo::class);
    }

    public function boot(): void
    {
        // Contact form: 5 submissions per 10 minutes per IP, 20 per day.
        RateLimiter::for('inquiries', function (Request $request) {
            return [
                Limit::perMinutes(10, 5)->by('inq-m:'.$request->ip()),
                Limit::perDay(20)->by('inq-d:'.$request->ip()),
            ];
        });

        // Navigation services (header dropdown + footer) for every page.
        View::composer(['partials.header', 'partials.footer', 'components.contact-form'], function ($view) {
            static $services;
            $services ??= Schema::hasTable('services')
                ? Service::query()->published()->get(['slug', 'nav_title', 'short_title', 'category', 'icon'])
                : collect();
            $view->with('navServices', $services);
        });
    }
}
