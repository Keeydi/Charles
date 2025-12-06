<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('M d, Y h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('full_name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(['first_name', 'last_name'])
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->icon('heroicon-m-envelope')
                    ->copyable(),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'general' => 'General Inquiry',
                        'sacraments' => 'Sacraments',
                        'ministries' => 'Ministries',
                        'events' => 'Events',
                        'donations' => 'Donations',
                        'support' => 'Pastoral Support',
                        'other' => 'Other',
                        default => ucfirst($state),
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'gray',
                        'sacraments' => 'info',
                        'ministries' => 'success',
                        'events' => 'warning',
                        'donations' => 'danger',
                        'support' => 'primary',
                        'other' => 'gray',
                        default => 'gray',
                    }),

                IconColumn::make('is_read')
                    ->label('Read')
                    ->boolean()
                    ->trueIcon('heroicon-m-check-circle')
                    ->falseIcon('heroicon-m-envelope-open')
                    ->toggleable(),

                TextColumn::make('message')
                    ->label('Message Preview')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_read')
                    ->options([
                        true => 'Read',
                        false => 'Unread',
                    ])
                    ->label('Status'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->slideOver(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
