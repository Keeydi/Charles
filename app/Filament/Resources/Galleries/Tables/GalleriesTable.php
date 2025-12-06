<?php

namespace App\Filament\Resources\Galleries\Tables;

use App\Models\Gallery;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class GalleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ViewColumn::make('photo')
                    ->label('Photo')
                    ->view('filament.tables.columns.gallery-image'),

                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                TextColumn::make('album.name')
                    ->label('Album')
                    ->sortable()
                    ->searchable(),

                BadgeColumn::make('category')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'masses_liturgy' => 'Masses & Liturgy',
                        'events_celebrations' => 'Events & Celebrations',
                        'community_service' => 'Community Service',
                        'church_facilities' => 'Church Facilities',
                        'sacraments' => 'Sacraments',
                        'youth_ministry' => 'Youth Ministry',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    })
                    ->colors([
                        'amber' => 'masses_liturgy',
                        'green' => 'events_celebrations',
                        'blue' => 'community_service',
                        'gray' => 'church_facilities',
                        'purple' => 'sacraments',
                        'red' => 'youth_ministry',
                    ]),

                TextColumn::make('photo_date')
                    ->date('M j, Y')
                    ->sortable()
                    ->label('Photo Date'),

                TextColumn::make('photographer')
                    ->limit(20)
                    ->toggleable(),

                IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),

                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Sort Order')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('album_id')
                    ->label('Album')
                    ->relationship('album', 'name'),

                SelectFilter::make('category')
                    ->options([
                        'masses_liturgy' => 'Masses & Liturgy',
                        'events_celebrations' => 'Events & Celebrations',
                        'community_service' => 'Community Service',
                        'church_facilities' => 'Church Facilities',
                        'sacraments' => 'Sacraments',
                        'youth_ministry' => 'Youth Ministry',
                    ]),

                Filter::make('featured')
                    ->query(fn (Builder $query): Builder => $query->where('is_featured', true))
                    ->label('Featured Photos'),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active Photos',
                        'archived' => 'Archived Photos',
                        'all' => 'All Photos',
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
                    ->visible(fn (Gallery $record): bool => $record->archived_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Archive Gallery Photo')
                    ->modalDescription('This will hide the photo from active gallery listings but keep its history. You can restore it at any time.')
                    ->action(function (Gallery $record): void {
                        $record->archive(auth()->user());
                    })
                    ->successNotificationTitle('Gallery photo archived successfully'),
                Action::make('restore')
                    ->label('Restore')
                    ->color('success')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn (Gallery $record): bool => $record->archived_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading('Restore Gallery Photo')
                    ->modalDescription('This will return the photo to the active gallery list.')
                    ->action(function (Gallery $record): void {
                        $record->restore();
                    })
                    ->successNotificationTitle('Gallery photo restored successfully'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
    }
}
