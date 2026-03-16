<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Http\Middleware;

use Closure;
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        // Check if logging is enabled
        if (! config('filament-api-monitor.logging.enabled', true)) {
            return $next($request);
        }

        // Check excluded paths
        $excludedPaths = array_filter(config('filament-api-monitor.exclude_paths', []));
        foreach ($excludedPaths as $excludedPath) {
            if ($request->is($excludedPath)) {
                return $next($request);
            }
        }

        $response = $next($request);

        // Calculate response time
        $responseTime = round((microtime(true) - $startTime) * 1000, 2);

        // Log the request
        try {
            ApiRequestLog::create([
                'api_key_id' => auth('sanctum')?->id() ?: null,
                'user_id' => auth('api')?->id() ?: null,
                'endpoint' => $request->path(),
                'method' => $request->method(),
                'status_code' => $response->status(),
                'response_time_ms' => $responseTime,
                'request_ip' => $this->getClientIp($request),
                'request_headers' => config('filament-api-monitor.logging.log_request_headers', false)
                    ? json_encode($request->headers->all())
                    : null,
                'response_body' => config('filament-api-monitor.logging.log_response_body', false)
                    ? $response->content()
                    : null,
            ]);
        } catch (\Throwable $e) {
            // Silently fail to avoid breaking the API
            \Log::warning('API Monitor: Failed to log request', [
                'error' => $e->getMessage(),
                'path' => $request->path(),
            ]);
        }

        return $response;
    }

    private function getClientIp(Request $request): string
    {
        return $request->ip() ?? '0.0.0.0';
    }
}
