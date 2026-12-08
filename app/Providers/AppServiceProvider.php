<?php

namespace App\Providers;

use App\Http\Responses\ContactFormResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        // Every message of the contact form lands in an inbox at MADE, so one visitor gets ten tries in ten minutes.
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinutes(10, 10)
            ->by((string) $request->ip())
            ->response(fn (Request $request): RedirectResponse => ContactFormResponse::problem(
                $request,
                (string) __('site.contact_form.too_many'),
            )));
    }
}
