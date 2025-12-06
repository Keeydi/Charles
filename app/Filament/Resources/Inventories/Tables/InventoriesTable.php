<?php

namespace App\Filament\Resources\Inventories\Tables;

use App\Models\Inventory;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InventoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),

                TextColumn::make('stock')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state): string => $state < 10 ? 'warning' : 'success'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active Items',
                        'archived' => 'Archived Items',
                        'all' => 'All Items',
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
                ViewAction::make()
                    ->slideOver(),
                EditAction::make()
                    ->slideOver(),
                Action::make('archive')
                    ->label('Archive')
                    ->color('warning')
                    ->icon('heroicon-o-archive-box')
                    ->visible(fn (Inventory $record): bool => $record->archived_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Archive Inventory Item')
                    ->modalDescription('This will hide the item from active inventory but keep its history. You can restore it at any time.')
                    ->action(function (Inventory $record): void {
                        $record->archive(auth()->user());
                    })
                    ->successNotificationTitle('Inventory item archived successfully'),
                Action::make('restore')
                    ->label('Restore')
                    ->color('success')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn (Inventory $record): bool => $record->archived_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading('Restore Inventory Item')
                    ->modalDescription('This will return the item to the active inventory list.')
                    ->action(function (Inventory $record): void {
                        $record->restore();
                    })
                    ->successNotificationTitle('Inventory item restored successfully'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->slideOver(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
