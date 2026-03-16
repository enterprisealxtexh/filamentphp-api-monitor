<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Providers;

use EnterpriseAlxTech\FilamentApiMonitor\FilamentApiMonitorPlugin;
use Illuminate\Support\ServiceProvider;

class FilamentApiMonitorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/filament-api-monitor.php',
            'filament-api-monitor'
        );
    }

    public function boot(): void
    {
        // Publish migrations
        $this->publishes([
            __DIR__ . '/../../database/migrations' => database_path('migrations/filament-api-monitor'),
        ], 'filament-api-monitor-migrations');

        // Publish config
        $this->publishes([
            __DIR__ . '/../../config/filament-api-monitor.php' => config_path('filament-api-monitor.php'),
        ], 'filament-api-monitor-config');

        // Register commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                \EnterpriseAlxTech\FilamentApiMonitor\Console\Commands\CleanupApiLogs::class,
            ]);
        }
    }
}
