<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RequestObservability
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);
        $requestId = $this->requestId($request);

        Log::shareContext([
            'request_id' => $requestId,
            'ip' => $request->ip(),
            'endpoint' => $request->method().' '.$request->path(),
            'module' => $this->module($request),
            'user_id' => $request->user()?->getAuthIdentifier(),
        ]);

        $response = $next($request);
        $durationMs = round((microtime(true) - $startedAt) * 1000, 2);
        $memoryMb = round(memory_get_peak_usage(true) / 1024 / 1024, 2);

        $response->headers->set('X-Request-ID', $requestId);
        $response->headers->set('X-Response-Time', $durationMs.'ms');

        Log::info('HTTP request handled', [
            'request_id' => $requestId,
            'method' => $request->method(),
            'path' => $request->path(),
            'route' => $request->route()?->getName(),
            'endpoint' => $request->method().' '.($request->route()?->uri() ?? $request->path()),
            'module' => $this->module($request),
            'status' => $response->getStatusCode(),
            'duration_ms' => $durationMs,
            'memory_mb' => $memoryMb,
            'user_id' => $request->user()?->getAuthIdentifier(),
            'ip' => $request->ip(),
        ]);

        return $response;
    }

    private function requestId(Request $request): string
    {
        $incoming = $request->headers->get('X-Request-ID');

        if (is_string($incoming) && preg_match('/^[A-Za-z0-9_.:-]{8,80}$/', $incoming) === 1) {
            return $incoming;
        }

        return (string) Str::uuid();
    }

    private function module(Request $request): string
    {
        if ($request->is('health', 'up', 'api/ping')) {
            return 'health';
        }

        if ($request->is('api/login', 'api/logout', 'api/me', 'api/profile', 'api/forgot-password', 'api/reset-password')) {
            return 'auth';
        }

        $segments = $request->segments();
        $firstSegment = isset($segments[0]) && is_string($segments[0]) ? $segments[0] : 'system';
        $secondSegment = isset($segments[1]) && is_string($segments[1]) ? $segments[1] : 'api';
        $module = $firstSegment === 'api' ? $secondSegment : $firstSegment;

        return str_replace('-', '_', $module);
    }
}
