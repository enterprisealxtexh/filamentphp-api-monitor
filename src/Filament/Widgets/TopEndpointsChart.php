<?php

namespace EnterpriseAlxTech\FilamentApiMonitor\Filament\Widgets;

use EnterpriseAlxTech\FilamentApiMonitor\Models\ApiRequestLog;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class TopEndpointsChart extends ChartWidget
{
    protected static ?string $heading = 'Top 10 Endpoints';

    protected function getData(): array
    {
        $last7Days = Carbon::now()->subDays(7);

        $topEndpoints = ApiRequestLog::where('created_at', '>=', $last7Days)
            ->selectRaw('endpoint, COUNT(*) as count')
            ->groupBy('endpoint')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Requests',
                    'data' => $topEndpoints->pluck('count')->toArray(),
                    'backgroundColor' => [
                        '#334EAC',
                        '#3B5BDB',
                        '#4569E5',
                        '#4D77EE',
                        '#5585F7',
                        '#5D93FF',
                        '#7BA6FF',
                        '#99B9FF',
                        '#B7CCFF',
                        '#D5DFFF',
                    ],
                ],
            ],
            'labels' => $topEndpoints->pluck('endpoint')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}
