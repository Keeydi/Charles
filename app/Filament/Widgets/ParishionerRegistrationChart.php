<?php

namespace App\Filament\Widgets;

use App\Models\Parishioner;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class ParishionerRegistrationChart extends ApexChartWidget
{
    protected static ?string $chartId = 'parishionerRegistrationChart';

    protected static ?string $heading = 'Parishioner Registrations (Last 6 Months)';

    protected static ?int $sort = 2;

    protected function getOptions(): array
    {
        $data = $this->getChartData();

        return [
            'chart' => [
                'type' => 'line',
                'height' => 300,
                'toolbar' => [
                    'show' => true,
                ],
            ],
            'series' => [
                [
                    'name' => 'New Parishioners',
                    'data' => $data['counts'],
                ],
            ],
            'xaxis' => [
                'categories' => $data['months'],
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'fontFamily' => 'inherit',
                    ],
                ],
            ],
            'colors' => ['#10b981'],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 3,
            ],
            'dataLabels' => [
                'enabled' => true,
            ],
            'markers' => [
                'size' => 5,
            ],
            'grid' => [
                'show' => true,
            ],
        ];
    }

    protected function getChartData(): array
    {
        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $count = Parishioner::active()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $counts[] = $count;
        }

        return [
            'months' => $months,
            'counts' => $counts,
        ];
    }
}
