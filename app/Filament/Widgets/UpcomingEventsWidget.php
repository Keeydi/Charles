<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class UpcomingEventsWidget extends BaseWidget
{
    protected static ?int $sort = 7;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Event::query()
                    ->active()
                    ->upcoming()
                    ->orderBy('event_date', 'asc')
                    ->limit(8)
            )
            ->heading('Upcoming Events')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30),

                TextColumn::make('category_label')
                    ->label('Category')
                    ->badge()
                    ->color(fn ($record): string => $record->category_color),

                TextColumn::make('event_date')
                    ->label('Date')
                    ->date('M d, Y')
                    ->sortable(),

                TextColumn::make('event_time')
                    ->label('Time')
                    ->time('g:i A'),

                TextColumn::make('location')
                    ->limit(30)
                    ->searchable(),

                TextColumn::make('max_participants')
                    ->label('Max Participants')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('is_featured')
                    ->label('Featured')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No'),
            ])
            ->paginated(false);
    }
}
