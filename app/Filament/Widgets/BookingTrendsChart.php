<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class BookingTrendsChart extends ApexChartWidget
{
    protected static ?string $chartId = 'bookingTrendsChart';

    protected static ?string $heading = 'Booking Trends (Last 3 Months)';

    protected static ?int $sort = 3;

    protected function getOptions(): array
    {
        $data = $this->getChartData();

        return [
            'chart' => [
                'type' => 'area',
                'height' => 300,
                'toolbar' => [
                    'show' => true,
                ],
            ],
            'series' => [
                [
                    'name' => 'Pending',
                    'data' => $data['pending'],
                ],
                [
                    'name' => 'Accepted',
                    'data' => $data['accepted'],
                ],
                [
                    'name' => 'Rejected',
                    'data' => $data['rejected'],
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
            'colors' => ['#f59e0b', '#10b981', '#ef4444'],
            'stroke' => [
                'curve' => 'smooth',
                'width' => 2,
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
            'legend' => [
                'show' => true,
                'position' => 'top',
            ],
            'fill' => [
                'type' => 'gradient',
                'gradient' => [
                    'shadeIntensity' => 1,
                    'opacityFrom' => 0.7,
                    'opacityTo' => 0.3,
                ],
            ],
        ];
    }

    protected function getChartData(): array
    {
        $months = [];
        $pending = [];
        $accepted = [];
        $rejected = [];

        for ($i = 2; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $pending[] = Booking::active()
                ->where('status', 'pending')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $accepted[] = Booking::active()
                ->where('status', 'accepted')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $rejected[] = Booking::active()
                ->where('status', 'rejected')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return [
            'months' => $months,
            'pending' => $pending,
            'accepted' => $accepted,
            'rejected' => $rejected,
        ];
    }
}
