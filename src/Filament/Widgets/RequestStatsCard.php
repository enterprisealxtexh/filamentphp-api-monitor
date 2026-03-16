<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets;

use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class RequestStatsCard extends BaseWidget
{
    protected function getStats(): array
    {
        $last24Hours = Carbon::now()->subHours(24);

        $totalRequests = ApiRequestLog::where('created_at', '>=', $last24Hours)->count();
        $successfulRequests = ApiRequestLog::where('created_at', '>=', $last24Hours)->successful()->count();
        $failedRequests = ApiRequestLog::where('created_at', '>=', $last24Hours)->failed()->count();

        $errorRate = $totalRequests > 0
            ? round(($failedRequests / $totalRequests) * 100, 2)
            : 0;

        $avgResponseTime = ApiRequestLog::where('created_at', '>=', $last24Hours)
            ->avg('response_time_ms') ?? 0;

        return [
            Stat::make('Total Requests (24h)', $totalRequests)
                ->description('API calls in the last 24 hours')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),

            Stat::make('Average Response Time', round($avgResponseTime, 2).'ms')
                ->description('Mean response latency')
                ->descriptionIcon('heroicon-m-clock')
                ->color($avgResponseTime < 100 ? 'success' : ($avgResponseTime < 500 ? 'warning' : 'danger')),

            Stat::make('Error Rate', $errorRate.'%')
                ->description($failedRequests.' failed requests')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($errorRate > 10 ? 'danger' : ($errorRate > 5 ? 'warning' : 'success')),
        ];
    }
}
