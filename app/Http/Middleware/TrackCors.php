<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Global middleware – wide-open CORS for the ad-track endpoint.
 *
 * Prepended BEFORE HandleCors so it can short-circuit the preflight and
 * attach "Access-Control-Allow-Origin: *" without HandleCors overriding it.
 *
 * For any request that does NOT match the track pattern, it simply
 * passes through to the next middleware (HandleCors) untouched.
 */
class TrackCors
{
    /**
     * The URI pattern that this middleware should handle.
     */
    private const TRACK_PATTERN = 'api/ads/*/track';     // wildcard matches UUID codes too

    public function handle(Request $request, Closure $next): Response
    {
        // Only intercept requests that match the track endpoint.
        if (! $request->is(self::TRACK_PATTERN)) {
            return $next($request);
        }

        // ---- Preflight (OPTIONS) – return immediately ----
        if ($request->getMethod() === 'OPTIONS') {
            return response()->noContent(204)
                ->withHeaders($this->corsHeaders());
        }

        // ---- Actual request (POST) ----
        /** @var Response $response */
        $response = $next($request);

        foreach ($this->corsHeaders() as $key => $value) {
            $response->headers->set($key, $value, true);
        }

        // Remove credentials flag – invalid when origin is "*"
        $response->headers->remove('Access-Control-Allow-Credentials');

        return $response;
    }

    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin'  => '*',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
            'Access-Control-Max-Age'       => '600',
        ];
    }
}
