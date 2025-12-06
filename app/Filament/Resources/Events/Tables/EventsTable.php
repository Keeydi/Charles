<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\Event;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->size(60)
                    ->circular(),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                BadgeColumn::make('category')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'liturgical' => 'Liturgical',
                        'community' => 'Community',
                        'youth_ministry' => 'Youth Ministry',
                        'special_events' => 'Special Events',
                        default => ucfirst($state),
                    })
                    ->colors([
                        'amber' => 'liturgical',
                        'green' => 'community',
                        'blue' => 'youth_ministry',
                        'purple' => 'special_events',
                    ]),

                TextColumn::make('event_date')
                    ->date('M j, Y')
                    ->sortable(),

                TextColumn::make('event_time')
                    ->time('g:i A'),

                TextColumn::make('location')
                    ->limit(20)
                    ->toggleable(),

                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),

                IconColumn::make('requires_registration')
                    ->boolean()
                    ->label('Registration')
                    ->toggleable(),

                TextColumn::make('max_participants')
                    ->label('Max Participants')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('registration_fee')
                    ->money('PHP')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options([
                        'liturgical' => 'Liturgical',
                        'community' => 'Community',
                        'youth_ministry' => 'Youth Ministry',
                        'special_events' => 'Special Events',
                    ]),

                Filter::make('featured')
                    ->query(fn (Builder $query): Builder => $query->where('is_featured', true))
                    ->label('Featured Events'),

                Filter::make('upcoming')
                    ->query(fn (Builder $query): Builder => $query->where('event_date', '>=', today()))
                    ->label('Upcoming Events'),

                Filter::make('past')
                    ->query(fn (Builder $query): Builder => $query->where('event_date', '<', today()))
                    ->label('Past Events'),

                Filter::make('requires_registration')
                    ->query(fn (Builder $query): Builder => $query->where('requires_registration', true))
                    ->label('Registration Required'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active Events',
                        'archived' => 'Archived Events',
                        'all' => 'All Events',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? 'active') {
                            'active' => $query->active(),
                            'archived' => $query->archived(),
                            'all' => $query,
                            default => $query->active(),
                        };
                    })
                    ->default('active'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('archive')
                    ->label('Archive')
                    ->color('warning')
                    ->icon('heroicon-o-archive-box')
                    ->visible(fn (Event $record): bool => $record->archived_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Archive Event')
                    ->modalDescription('This will hide the event from active listings but keep its history. You can restore it at any time.')
                    ->action(function (Event $record): void {
                        $record->archive(auth()->user());
                    })
                    ->successNotificationTitle('Event archived successfully'),
                Action::make('restore')
                    ->label('Restore')
                    ->color('success')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn (Event $record): bool => $record->archived_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading('Restore Event')
                    ->modalDescription('This will return the event to the active events list.')
                    ->action(function (Event $record): void {
                        $record->restore();
                    })
                    ->successNotificationTitle('Event restored successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('event_date', 'desc');
    }
}
