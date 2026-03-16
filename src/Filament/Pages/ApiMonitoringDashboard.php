<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Pages;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\RequestsChart;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\RequestStatsCard;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\TopEndpointsChart;
use Filament\Pages\Page;

class ApiMonitoringDashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-signal-slot';

    protected static ?string $navigationGroup = 'API Monitoring';

    protected static ?int $navigationSort = 0;

    protected static string $view = 'filament-api-monitor::pages.api-monitoring-dashboard';

    public static function getLabel(): string
    {
        return 'API Monitoring';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RequestStatsCard::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            RequestsChart::class,
            TopEndpointsChart::class,
        ];
    }
}
