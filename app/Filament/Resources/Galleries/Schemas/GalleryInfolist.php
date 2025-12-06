<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Photo Information')
                    ->schema([
                        ImageEntry::make('image_path')
                            ->disk('public')
                            ->height(300)
                            ->label('Photo')
                            ->columnSpanFull(),

                        TextEntry::make('title')
                            ->size('lg')
                            ->weight('bold'),

                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('No description available'),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('category_label')
                                    ->label('Category')
                                    ->badge()
                                    ->color(fn ($record) => match ($record->category) {
                                        'masses_liturgy' => 'amber',
                                        'events_celebrations' => 'green',
                                        'community_service' => 'blue',
                                        'church_facilities' => 'gray',
                                        'sacraments' => 'purple',
                                        'youth_ministry' => 'red',
                                        default => 'gray',
                                    }),

                                TextEntry::make('photo_date')
                                    ->date('F j, Y')
                                    ->label('Photo Date'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextEntry::make('photographer')
                                    ->placeholder('Unknown photographer'),

                                TextEntry::make('sort_order')
                                    ->label('Sort Order'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                IconEntry::make('is_featured')
                                    ->boolean()
                                    ->label('Featured Photo'),

                                IconEntry::make('is_active')
                                    ->boolean()
                                    ->label('Active'),
                            ]),
                    ]),

                Section::make('Metadata')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('created_at')
                                    ->dateTime()
                                    ->label('Created'),

                                TextEntry::make('updated_at')
                                    ->dateTime()
                                    ->label('Last Updated'),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
