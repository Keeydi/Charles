<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class PaymentRevenueChart extends ApexChartWidget
{
    protected static ?string $chartId = 'paymentRevenueChart';

    protected static ?string $heading = 'Monthly Revenue (Last 6 Months)';

    protected static ?int $sort = 5;

    protected function getOptions(): array
    {
        $data = $this->getChartData();

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
                'toolbar' => [
                    'show' => true,
                ],
            ],
            'series' => [
                [
                    'name' => 'Revenue (₱)',
                    'data' => $data['revenue'],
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
            'plotOptions' => [
                'bar' => [
                    'borderRadius' => 5,
                    'dataLabels' => [
                        'position' => 'top',
                    ],
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => -20,
                'style' => [
                    'fontSize' => '12px',
                    'colors' => ['#304758'],
                ],
            ],
        ];
    }

    protected function getChartData(): array
    {
        $months = [];
        $revenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');

            $monthRevenue = Booking::active()
                ->where('payment_status', 'paid_on_site')
                ->whereYear('payment_date', $date->year)
                ->whereMonth('payment_date', $date->month)
                ->sum('amount');

            $revenue[] = floatval($monthRevenue);
        }

        return [
            'months' => $months,
            'revenue' => $revenue,
        ];
    }
}
