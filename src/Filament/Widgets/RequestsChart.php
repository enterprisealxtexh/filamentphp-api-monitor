<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets;

use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RequestsChart extends ChartWidget
{
    protected static ?string $heading = 'API Requests (7 Days)';

    protected function getData(): array
    {
        $last7Days = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $count = ApiRequestLog::whereDate('created_at', $date)->count();
            $last7Days[$date] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Requests',
                    'data' => $last7Days->values()->toArray(),
                    'borderColor' => '#334EAC',
                    'backgroundColor' => 'rgba(51, 78, 172, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $last7Days->keys()->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
