<?php

namespace App\Filament\Widgets;

use App\Models\Inventory;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LowStockInventoryWidget extends BaseWidget
{
    protected static ?int $sort = 8;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Inventory::query()
                    ->active()
                    ->lowStock()
                    ->orderBy('stock', 'asc')
            )
            ->heading('Low Stock Alert')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('stock')
                    ->label('Current Stock')
                    ->badge()
                    ->color(fn ($record): string => $record->stock <= 0 ? 'danger' : 'warning')
                    ->sortable(),

                TextColumn::make('low_stock_threshold')
                    ->label('Threshold')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('stock_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($record): string => $record->stock_status_color)
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'out_of_stock' => 'Out of Stock',
                        'low_stock' => 'Low Stock',
                        'in_stock' => 'In Stock',
                        default => ucfirst(str_replace('_', ' ', $state)),
                    }),

                TextColumn::make('price')
                    ->money('PHP')
                    ->sortable(),
            ])
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
