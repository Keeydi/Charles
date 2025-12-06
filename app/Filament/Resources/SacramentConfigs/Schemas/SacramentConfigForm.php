<?php

namespace App\Filament\Resources\SacramentConfigs\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SacramentConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->schema([

                        TextInput::make('sacrament_type')
                            ->label('Sacrament Type')
                            ->placeholder('e.g., Binyag, Wedding, Confirmation')
                            ->required()
                            ->disabled(fn ($record) => $record !== null)
                            ->helperText('Unique identifier for this sacrament type. Cannot be changed after creation.'),
                        Toggle::make('is_active')
                            ->required(),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Requirements & Policies')
                    ->schema([
                        RichEditor::make('required_documents')
                            ->label('Required Documents')
                            ->placeholder('List required documents (one per line)')
                            ->helperText('Enter each document requirement on a new line')
                            ->columnSpanFull(),
                        TextInput::make('pricing')
                            ->numeric()
                            ->label('Pricing')
                            ->placeholder('Enter pricing details and fee structure')
                            ->columnSpanFull(),
                        Textarea::make('booking_policies')
                            ->label('Booking Policies')
                            ->placeholder('Enter booking policies and guidelines')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Scheduling')
                    ->description('Configure available time slots and days for this sacrament')
                    ->schema([
                        CheckboxList::make('allowed_days')
                            ->label('Allowed Days of the Week')
                            ->descriptions([
                                '0' => 'Sunday',
                                '1' => 'Monday',
                                '2' => 'Tuesday',
                                '3' => 'Wednesday',
                                '4' => 'Thursday',
                                '5' => 'Friday',
                                '6' => 'Saturday',
                            ])
                            ->options([
                                '0' => 'Sunday',
                                '1' => 'Monday',
                                '2' => 'Tuesday',
                                '3' => 'Wednesday',
                                '4' => 'Thursday',
                                '5' => 'Friday',
                                '6' => 'Saturday',
                            ])
                            ->columns(2)
                            ->required()
                            ->columnSpanFull(),

                        Repeater::make('available_times')
                            ->label('Available Time Slots')
                            ->schema([
                                TimePicker::make('time')
                                    ->label('Time')
                                    ->required()
                                    ->seconds(false)
                                    ->format('H:i')
                                    ->displayFormat('g:i A'),
                                TextInput::make('label')
                                    ->label('Display Label')
                                    ->placeholder('e.g., Morning Service, Afternoon Service')
                                    ->helperText('Optional custom label for this time slot'),
                                Toggle::make('is_available')
                                    ->label('Available')
                                    ->default(true),
                            ])
                            ->columns(3)
                            ->itemLabel(fn (array $state): ?string => isset($state['time'])
                                    ? \Carbon\Carbon::parse($state['time'])->format('g:i A').($state['label'] ? ' - '.$state['label'] : '')
                                    : null
                            )
                            ->collapsible()
                            ->defaultItems(1)
                            ->addActionLabel('Add Time Slot')
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

            ]);
    }
}
