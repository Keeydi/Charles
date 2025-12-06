<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                Select::make('category')
                                    ->required()
                                    ->native(false)
                                    ->options([
                                        'liturgical' => 'Liturgical',
                                        'community' => 'Community',
                                        'youth_ministry' => 'Youth Ministry',
                                        'special_events' => 'Special Events',
                                    ]),

                                TextInput::make('location')
                                    ->maxLength(255),
                            ]),

                        Grid::make(2)
                            ->schema([
                                DatePicker::make('event_date')
                                    ->required()
                                    ->native(false)
                                    ->minDate(today())
                                    ->rule('after_or_equal:today'),

                                TimePicker::make('event_time')
                                    ->required()
                                    ->native(false),
                            ]),

                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('events')
                            ->visibility('public')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ]),

                Section::make('Event Settings')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured Event'),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),

                                Toggle::make('requires_registration')
                                    ->label('Requires Registration'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('max_participants')
                                    ->numeric()
                                    ->minValue(1)
                                    ->visible(fn ($get) => $get('requires_registration')),

                                TextInput::make('registration_fee')
                                    ->numeric()
                                    ->prefix('₱')
                                    ->step(0.01)
                                    ->visible(fn ($get) => $get('requires_registration')),
                            ]),

                        Textarea::make('additional_info')
                            ->label('Additional Information')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
