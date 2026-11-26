<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\OrganizationSettingsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use App\Models\LiveSession;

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
        $resolve = config('app.http_resolve', []);

        if (is_array($resolve) && $resolve !== []) {
            Http::globalOptions([
                'curl' => [
                    CURLOPT_RESOLVE => $resolve,
                ],
            ]);
        }

        // Existing sidebar data: live session status
        View::composer('components.sidebar', function ($view) {
            $hasLiveStream = LiveSession::where('key', 'live_session_url')
                ->whereNotNull('value')
                ->where('value', '!=', '')
                ->exists();

            $view->with('hasLiveStream', $hasLiveStream);
        });

        // Organization branding from CMS API
        View::composer('components.sidebar', function ($view) {
            $organization = app(OrganizationSettingsService::class)->get();

            $view->with('organization', $organization);
        });

        View::composer('layouts.app', function ($view) {
            $organization = app(OrganizationSettingsService::class)->get();

            $view->with('organization', $organization);
        });
    }
}
