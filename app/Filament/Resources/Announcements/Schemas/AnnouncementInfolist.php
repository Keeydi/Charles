<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnnouncementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Announcement Information')
                    ->schema([
                        TextEntry::make('title')
                            ->size('lg')
                            ->weight('bold')
                            ->columnSpanFull(),

                        Flex::make([
                            TextEntry::make('category')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'urgent' => 'red',
                                    'mass_schedule' => 'blue',
                                    'events' => 'green',
                                    'general' => 'gray',
                                    'ministry' => 'purple',
                                    'sacraments' => 'amber',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn ($record) => $record->category_label),

                            TextEntry::make('priority')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'high' => 'red',
                                    'medium' => 'yellow',
                                    'low' => 'green',
                                    default => 'gray',
                                })
                                ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                        ])->from('md'),

                        TextEntry::make('content')
                            ->html()
                            ->columnSpanFull(),

                        TextEntry::make('excerpt')
                            ->columnSpanFull()
                            ->placeholder('No excerpt available'),

                        Flex::make([
                            TextEntry::make('author')
                                ->placeholder('No author specified'),

                            TextEntry::make('announcement_date')
                                ->date('F j, Y')
                                ->label('Announcement Date'),
                        ])->from('md'),

                        Flex::make([
                            TextEntry::make('expires_at')
                                ->date('F j, Y')
                                ->label('Expires')
                                ->placeholder('No expiration'),

                            TextEntry::make('sort_order')
                                ->label('Sort Order'),
                        ])->from('md'),

                        TextEntry::make('tags')
                            ->badge()
                            ->separator(',')
                            ->columnSpanFull()
                            ->placeholder('No tags'),

                        Flex::make([
                            IconEntry::make('is_featured')
                                ->boolean()
                                ->label('Featured'),

                            IconEntry::make('is_active')
                                ->boolean()
                                ->label('Active'),
                        ])->from('md'),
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
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
