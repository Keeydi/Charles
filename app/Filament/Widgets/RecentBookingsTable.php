<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentBookingsTable extends BaseWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()
                    ->active()
                    ->with(['parishioner', 'processedBy'])
                    ->latest()
                    ->limit(10)
            )
            ->heading('Recent Bookings')
            ->columns([
                TextColumn::make('parishioner.full_name')
                    ->label('Parishioner')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sacrament_display_name')
                    ->label('Sacrament')
                    ->searchable(),

                TextColumn::make('requested_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                        'rescheduled' => 'info',
                        default => 'secondary',
                    }),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid_on_site' => 'success',
                        'unpaid' => 'warning',
                        default => 'secondary',
                    }),

                TextColumn::make('amount')
                    ->money('PHP')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
