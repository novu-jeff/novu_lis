<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackWebsiteVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        // Track public page views only.
        if (!$this->shouldTrack($request)) {
            return $next($request);
        }

        // Persistent browser visitor ID.
        $visitorId = $request->cookie('lis_visitor');

        if (
            !is_string($visitorId) ||
            !preg_match('/^[a-zA-Z0-9]{64}$/', $visitorId)
        ) {
            $visitorId = Str::random(64);
            $newVisitor = true;
        } else {
            $newVisitor = false;
        }

        // Let the request finish before recording the visit.
        $response = $next($request);

        // Count only successful responses.
        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            if ($newVisitor) {
                $this->attachVisitorCookie($response, $request, $visitorId);
            }

            return $response;
        }

        try {
            $visitorHash = hash_hmac(
                'sha256',
                $visitorId,
                config('app.key')
            );

            $pagePath = '/' . ltrim($request->path(), '/');

            if ($pagePath === '/') {
                $pagePath = '/';
            }

            $pageType = $this->getPageType($pagePath);

            $documentId = $this->getDocumentId($request);

            $apiUrl = rtrim(
                config('services.cms.api_url'),
                '/'
            ) . '/internal/analytics/visit';

            $token = config('services.cms.internal_api_token');

            if (empty($apiUrl) || empty($token)) {
                Log::warning('Website analytics API configuration is missing.');
            } else {
                $apiResponse = Http::withToken($token)
                    ->acceptJson()
                    ->asJson()
                    ->timeout(5)
                    ->post($apiUrl, [
                        'visitor_hash' => $visitorHash,
                        'page_path' => $pagePath,
                        'page_type' => $pageType,
                        'document_id' => $documentId,
                        'visited_at' => Carbon::now(config('app.timezone'))
                            ->toIso8601String(),
                    ]);

                if (!$apiResponse->successful()) {
                    Log::warning('CMS analytics API request failed.', [
                        'status' => $apiResponse->status(),
                        'response' => $apiResponse->body(),
                        'page_path' => $pagePath,
                    ]);
                }
            }
        } catch (Throwable $e) {
            // Analytics must never break the public LIS website.
            Log::error('Website visit tracking failed.', [
                'message' => $e->getMessage(),
            ]);
        }

        if ($newVisitor) {
            $this->attachVisitorCookie($response, $request, $visitorId);
        }

        return $response;
    }

    private function shouldTrack(Request $request): bool
    {
        if (!$request->isMethod('GET')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        if ($request->routeIs(
            'login',
            'register',
            'password.*',
            'admin.*',
            'secretary.*',
            'member.*',
            'committee-portal.*'
        )) {
            return false;
        }

        $excludedPaths = [
            'login',
            'register',
            'logout',
            'admin',
            'secretary',
            'member',
            'committee-portal',
            'api',
        ];

        foreach ($excludedPaths as $path) {
            if (
                $request->is($path) ||
                $request->is($path . '/*')
            ) {
                return false;
            }
        }

        return true;
    }

    private function getPageType(string $path): string
    {
        $path = strtolower($path);

        if (str_contains($path, 'ordinance')) {
            return 'ordinance';
        }

        if (str_contains($path, 'resolution')) {
            return 'resolution';
        }

        if (str_contains($path, 'document')) {
            return 'document';
        }

        if (str_contains($path, 'committee')) {
            return 'committee';
        }

        if (str_contains($path, 'member')) {
            return 'member';
        }

        return 'page';
    }

    private function getDocumentId(Request $request): ?int
    {
        $route = $request->route();

        if (!$route) {
            return null;
        }

        $parameters = $route->parameters();

        foreach (['document', 'documentId', 'id'] as $key) {
            if (!isset($parameters[$key])) {
                continue;
            }

            $value = $parameters[$key];

            if (is_object($value) && isset($value->id)) {
                $value = $value->id;
            }

            if (is_numeric($value)) {
                return (int) $value;
            }
        }

        return null;
    }

    private function attachVisitorCookie(
        Response $response,
        Request $request,
        string $visitorId
    ): void {
        $response->headers->setCookie(
            cookie(
                'lis_visitor',
                $visitorId,
                525600, // 1 year
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'Lax'
            )
        );
    }
}
