<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Full Name')
                            ->size('lg')
                            ->weight('bold'),

                        TextEntry::make('email')
                            ->label('Email Address')
                            ->icon('heroicon-m-envelope')
                            ->copyable(),

                        TextEntry::make('roles.name')
                            ->label('Role')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'Admin' => 'danger',
                                'Staff' => 'info',
                                default => 'gray',
                            }),

                        TextEntry::make('email_verified_at')
                            ->label('Email Verified At')
                            ->dateTime('F j, Y g:i A')
                            ->placeholder('Not verified'),
                    ])
                    ->columns(2),

                Section::make('Timestamps')
                    ->schema([
                        Flex::make([
                            TextEntry::make('created_at')
                                ->dateTime('F j, Y g:i A')
                                ->label('Created'),

                            TextEntry::make('updated_at')
                                ->dateTime('F j, Y g:i A')
                                ->label('Last Updated'),
                        ])->from('md'),
                    ])
                    ->collapsible(),
            ]);
    }
}
