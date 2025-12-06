<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('first_name')
                                    ->label('First Name')
                                    ->disabled()
                                    ->columnSpanFull(),

                                TextInput::make('last_name')
                                    ->label('Last Name')
                                    ->disabled()
                                    ->columnSpanFull(),
                            ]),

                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->disabled(),

                        TextInput::make('phone')
                            ->label('Phone Number')
                            ->disabled(),

                        Select::make('subject')
                            ->label('Subject')
                            ->options([
                                'general' => 'General Inquiry',
                                'sacraments' => 'Sacraments',
                                'ministries' => 'Ministries',
                                'events' => 'Events',
                                'donations' => 'Donations',
                                'support' => 'Pastoral Support',
                                'other' => 'Other',
                            ])
                            ->disabled(),
                    ]),

                Section::make('Message')
                    ->schema([
                        Textarea::make('message')
                            ->label('Message from Parishioner')
                            ->rows(8)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
