<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Http\Middleware;

use Closure;
use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiBlocklist;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiBlocklist
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if IP blocking is enabled
        if (! config('filament-api-monitor.ip_blocking.enabled', true)) {
            return $next($request);
        }

        $clientIp = $request->ip();

        // Check if IP is blocked
        $blocked = ApiBlocklist::active()
            ->where(function ($query) use ($clientIp) {
                $query->where('block_type', 'ip')
                    ->where('ip_address', $clientIp)
                    ->orWhere('block_type', 'both')
                    ->where('ip_address', $clientIp);
            })
            ->exists();

        if ($blocked) {
            return response()->json([
                'message' => 'Your IP address has been blocked from accessing this API',
                'error' => 'ip_blocked',
            ], 403);
        }

        return $next($request);
    }
}
