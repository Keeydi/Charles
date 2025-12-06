<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class SacramentDistributionChart extends ApexChartWidget
{
    protected static ?string $chartId = 'sacramentDistributionChart';

    protected static ?string $heading = 'Sacrament Bookings Distribution';

    protected static ?int $sort = 4;

    protected function getOptions(): array
    {
        $data = $this->getChartData();

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $data['counts'],
            'labels' => $data['labels'],
            'colors' => ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'],
            'legend' => [
                'show' => true,
                'position' => 'bottom',
                'labels' => [
                    'colors' => '#9ca3af',
                    'fontFamily' => 'inherit',
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
            ],
            'plotOptions' => [
                'pie' => [
                    'donut' => [
                        'size' => '65%',
                        'labels' => [
                            'show' => true,
                            'total' => [
                                'show' => true,
                                'label' => 'Total Bookings',
                                'fontFamily' => 'inherit',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    protected function getChartData(): array
    {
        $sacramentTypes = [
            'binyag' => 'Binyag',
            'first_communion' => 'First Communion',
            'confirmation' => 'Confirmation',
            'confession' => 'Confession',
            'wedding' => 'Wedding',
            'pagpapahid_ng_langis' => 'Pagpapahid ng Langis',
        ];

        $labels = [];
        $counts = [];

        foreach ($sacramentTypes as $key => $label) {
            $count = Booking::active()
                ->where('sacrament_type', $key)
                ->count();

            if ($count > 0) {
                $labels[] = $label;
                $counts[] = $count;
            }
        }

        return [
            'labels' => $labels,
            'counts' => $counts,
        ];
    }
}
