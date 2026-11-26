<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class OrganizationSettingsService
{
    public function get(): array
    {
        $cacheKey = 'cms.organization_settings';

        try {
            return Cache::remember(
                $cacheKey,
                now()->addMinutes(10),
                function () {
                    $url = config('services.organization_settings.url');
                    $token = config('services.organization_settings.token');

                    if (! $url || ! $token) {
                        return [];
                    }

                    $response = Http::acceptJson()
                        ->withToken($token)
                        ->connectTimeout(5)
                        ->timeout(10)
                        ->get($url);

                    if (! $response->successful()) {
                        throw new \RuntimeException(
                            'CMS organization settings API returned HTTP ' .
                            $response->status()
                        );
                    }

                    return $response->json() ?? [];
                }
            );
        } catch (Throwable $e) {
            report($e);

            // Use the last successful cached settings if available.
            return Cache::get($cacheKey, []);
        }
    }
}
