<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Inventory;
use App\Models\Parishioner;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalParishioners = Parishioner::active()->count();
        $parishionersThisMonth = Parishioner::active()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $parishionersLastMonth = Parishioner::active()
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $parishionersTrend = $parishionersLastMonth > 0
            ? (($parishionersThisMonth - $parishionersLastMonth) / $parishionersLastMonth) * 100
            : 0;

        $pendingBookings = Booking::pending()->active()->count();
        $totalBookingsThisMonth = Booking::active()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $totalBookingsLastMonth = Booking::active()
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        $bookingsTrend = $totalBookingsLastMonth > 0
            ? (($totalBookingsThisMonth - $totalBookingsLastMonth) / $totalBookingsLastMonth) * 100
            : 0;

        $upcomingEvents = Event::active()->upcoming()->count();
        $lowStockItems = Inventory::active()->lowStock()->count();

        $totalRevenue = Booking::active()
            ->where('payment_status', 'paid_on_site')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        return [
            Stat::make('Total Active Parishioners', number_format($totalParishioners))
                ->description($parishionersTrend >= 0
                    ? '+'.number_format($parishionersTrend, 1).'% increase'
                    : number_format($parishionersTrend, 1).'% decrease')
                ->descriptionIcon($parishionersTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($parishionersTrend >= 0 ? 'success' : 'danger')
                ->chart($this->getParishionerChart()),

            Stat::make('Pending Bookings', number_format($pendingBookings))
                ->description('Awaiting approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Upcoming Events', number_format($upcomingEvents))
                ->description('Scheduled events')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('Low Stock Items', number_format($lowStockItems))
                ->description('Need restocking')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStockItems > 0 ? 'danger' : 'success'),

            Stat::make('Monthly Revenue', '₱'.number_format($totalRevenue, 2))
                ->description('Payments this month')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),

            Stat::make('Total Bookings (This Month)', number_format($totalBookingsThisMonth))
                ->description($bookingsTrend >= 0
                    ? '+'.number_format($bookingsTrend, 1).'% from last month'
                    : number_format($bookingsTrend, 1).'% from last month')
                ->descriptionIcon($bookingsTrend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($bookingsTrend >= 0 ? 'success' : 'danger')
                ->chart($this->getBookingChart()),
        ];
    }

    protected function getParishionerChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Parishioner::active()
                ->whereDate('created_at', $date)
                ->count();
            $data[] = $count;
        }

        return $data;
    }

    protected function getBookingChart(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Booking::active()
                ->whereDate('created_at', $date)
                ->count();
            $data[] = $count;
        }

        return $data;
    }
}
