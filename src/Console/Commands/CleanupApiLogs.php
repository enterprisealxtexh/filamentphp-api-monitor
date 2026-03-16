<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Console\Commands;

use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Illuminate\Console\Command;

class CleanupApiLogs extends Command
{
    protected $signature = 'api-monitor:cleanup';

    protected $description = 'Delete API request logs older than the retention period configured in filament-api-monitor config';

    public function handle(): int
    {
        $retentionDays = (int) config('filament-api-monitor.logging.retention_days', 90);

        if ($retentionDays <= 0) {
            $this->info('API log retention is disabled.');

            return self::SUCCESS;
        }

        $cutoffDate = now()->subDays($retentionDays);

        $deleted = ApiRequestLog::where('created_at', '<', $cutoffDate)->delete();

        $this->info("Deleted $deleted API request logs older than $retentionDays days (before $cutoffDate).");

        return self::SUCCESS;
    }
}
