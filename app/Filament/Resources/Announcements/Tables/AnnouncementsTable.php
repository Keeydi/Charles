<?php

namespace App\Filament\Resources\Announcements\Tables;

use App\Models\Announcement;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->weight('semibold'),

                BadgeColumn::make('category')
                    ->formatStateUsing(fn ($record) => $record->category_label)
                    ->colors([
                        'red' => 'urgent',
                        'blue' => 'mass_schedule',
                        'green' => 'events',
                        'gray' => 'general',
                        'purple' => 'ministry',
                        'amber' => 'sacraments',
                    ])
                    ->sortable(),

                BadgeColumn::make('priority')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->colors([
                        'red' => 'high',
                        'yellow' => 'medium',
                        'green' => 'low',
                    ])
                    ->sortable(),

                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('author')
                    ->searchable()
                    ->sortable()
                    ->toggleable()
                    ->placeholder('No author'),

                TextColumn::make('announcement_date')
                    ->date('M j, Y')
                    ->label('Date')
                    ->sortable(),

                TextColumn::make('expires_at')
                    ->date('M j, Y')
                    ->label('Expires')
                    ->placeholder('No expiration')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime('M j, Y g:i A')
                    ->label('Created')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime('M j, Y g:i A')
                    ->label('Updated')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options([
                        'urgent' => 'Urgent',
                        'mass_schedule' => 'Mass Schedule',
                        'events' => 'Events',
                        'general' => 'General',
                        'ministry' => 'Ministry',
                        'sacraments' => 'Sacraments',
                    ]),

                SelectFilter::make('priority')
                    ->options([
                        'high' => 'High',
                        'medium' => 'Medium',
                        'low' => 'Low',
                    ]),

                Filter::make('featured')
                    ->query(fn (Builder $query): Builder => $query->where('is_featured', true))
                    ->label('Featured Announcements'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active Announcements',
                        'archived' => 'Archived Announcements',
                        'all' => 'All Announcements',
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

                Filter::make('not_expired')
                    ->query(fn (Builder $query): Builder => $query->notExpired())
                    ->label('Not Expired')
                    ->default(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('archive')
                    ->label('Archive')
                    ->color('warning')
                    ->icon('heroicon-o-archive-box')
                    ->visible(fn (Announcement $record): bool => $record->archived_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Archive Announcement')
                    ->modalDescription('This will hide the announcement from active listings but keep its history. You can restore it at any time.')
                    ->action(function (Announcement $record): void {
                        $record->archive(auth()->user());
                    })
                    ->successNotificationTitle('Announcement archived successfully'),
                Action::make('restore')
                    ->label('Restore')
                    ->color('success')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn (Announcement $record): bool => $record->archived_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading('Restore Announcement')
                    ->modalDescription('This will return the announcement to the active announcements list.')
                    ->action(function (Announcement $record): void {
                        $record->restore();
                    })
                    ->successNotificationTitle('Announcement restored successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('announcement_date', 'desc')
            ->emptyStateHeading('No announcements found')
            ->emptyStateDescription('Create your first announcement to get started.')
            ->emptyStateIcon('heroicon-o-megaphone');
    }
}
