<?php

namespace App\Filament\Resources\SacramentConfigs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SacramentConfigsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sacrament_type')
                    ->label('Sacrament')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                TextColumn::make('pricing.amount')
                    ->label('Price')
                    ->money('PHP')
                    ->default('—'),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->slideOver(),
                EditAction::make()
                    ->slideOver()
                    ->modalWidth('7xl'),
            ])
            ->headerActions([
                // CreateAction::make()
                //     ->slideOver(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
