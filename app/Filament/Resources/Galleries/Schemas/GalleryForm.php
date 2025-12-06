<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Photo Details')
                    ->schema([
                        Select::make('album_id')
                            ->label('Album')
                            ->relationship('album', 'name')
                            ->native(false)
                            ->preload()
                            ->columnSpanFull(),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Brief description of the photo...'),

                        FileUpload::make('image_path')
                            ->label('Photo')
                            ->image()
                            ->disk('public')
                            ->directory('gallery')
                            ->visibility('public')
                            ->imageEditor()
                            ->required()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'])
                            ->maxSize(10240) // 10MB
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                Select::make('category')
                                    ->required()
                                    ->native(false)
                                    ->options([
                                        'masses_liturgy' => 'Masses & Liturgy',
                                        'events_celebrations' => 'Events & Celebrations',
                                        'community_service' => 'Community Service',
                                        'church_facilities' => 'Church Facilities',
                                        'sacraments' => 'Sacraments',
                                        'youth_ministry' => 'Youth Ministry',
                                    ]),

                                DatePicker::make('photo_date')
                                    ->label('Photo Date')
                                    ->native(false)
                                    ->default(now())
                                    ->maxDate(now())
                                    ->rule('before_or_equal:today'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('photographer')
                                    ->maxLength(255)
                                    ->placeholder('Photographer name (optional)'),

                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0)
                                    ->label('Sort Order')
                                    ->helperText('Lower numbers appear first'),
                            ]),
                    ]),

                Section::make('Display Settings')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured Photo')
                                    ->helperText('Featured photos appear prominently'),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->helperText('Only active photos are shown publicly'),
                            ]),
                    ]),
            ]);
    }
}
