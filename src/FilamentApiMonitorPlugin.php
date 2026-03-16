<?php

namespace EnterpriseAlxTech\FilamentApiMonitor;

use EnterpriseAlxTech\FilamentApiMonitor\Filament\Pages\ApiMonitoringDashboard;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiBlocklistResource;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Resources\ApiRequestLogResource;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\RequestsChart;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\RequestStatsCard;
use EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets\TopEndpointsChart;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentApiMonitorPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-api-monitor';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                ApiRequestLogResource::class,
                ApiBlocklistResource::class,
            ])
            ->pages([
                ApiMonitoringDashboard::class,
            ])
            ->widgets([
                RequestStatsCard::class,
                RequestsChart::class,
                TopEndpointsChart::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
