<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BookingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Parishioner Information')
                    ->icon('heroicon-o-user')
                    ->columnSpanFull()
                    ->columns(2)
                    ->components([
                        TextEntry::make('parishioner.full_name')
                            ->label('Name'),
                        TextEntry::make('parishioner.email')
                            ->label('Email'),
                        TextEntry::make('parishioner.phone')
                            ->label('Phone'),
                        TextEntry::make('number_of_people')
                            ->label('Number of People')
                            ->numeric(),
                    ]),

                Section::make('Booking Details')
                    ->icon('heroicon-o-calendar')
                    ->columnSpanFull()
                    ->columns(3)
                    ->components([
                        TextEntry::make('sacramentConfig.sacrament_display_name')
                            ->label('Sacrament Type'),
                        TextEntry::make('requested_date')
                            ->label('Requested Date')
                            ->date('M d, Y'),
                        TextEntry::make('time_slot')
                            ->label('Time Slot'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'pending' => 'warning',
                                'accepted' => 'success',
                                'rejected' => 'danger',
                                'cancelled' => 'gray',
                                default => 'primary',
                            }),
                    ]),

                Section::make('Sacrament Information')
                    ->icon('heroicon-o-document-text')
                    ->columnSpanFull()
                    ->columns(2)
                    ->visible(fn ($record) => ! empty($record->sacrament_specific_data))
                    ->components([
                        TextEntry::make('sacrament_specific_data')
                            ->label('Details')
                            ->visible(fn ($record) => ! empty($record->sacrament_specific_data))
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) {
                                    return '';
                                }
                                $data = is_array($state) ? $state : (json_decode($state, true) ?? []);
                                if (! is_array($data) || empty($data)) {
                                    return '';
                                }
                                $output = [];
                                if (is_iterable($data)) {
                                    foreach ($data as $key => $value) {
                                        if (! empty($value)) {
                                            $label = ucwords(str_replace('_', ' ', $key));
                                            $output[] = "<strong>$label:</strong> $value";
                                        }
                                    }
                                }

                                return ! empty($output) ? implode('<br />', $output) : '';
                            })
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Payment Information')
                    ->icon('heroicon-o-banknotes')
                    ->columnSpanFull()
                    ->columns(3)
                    ->components([
                        TextEntry::make('amount')
                            ->label('Amount')
                            ->money('PHP')
                            ->weight('bold'),
                        TextEntry::make('fee_breakdown')
                            ->label('Fee Type')
                            ->formatStateUsing(fn ($state) => $state ?? '—'),
                        TextEntry::make('payment_status')
                            ->label('Payment Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'unpaid' => 'danger',
                                'paid_on_site' => 'success',
                                default => 'warning',
                            }),
                        TextEntry::make('onsite_receipt_number')
                            ->label('Receipt Number')
                            ->visible(fn ($record) => $record->payment_status === 'paid_on_site')
                            ->columnSpanFull(),
                    ]),

                Section::make('Sponsors')
                    ->icon('heroicon-o-users')
                    ->columnSpanFull()
                    ->visible(fn ($record) => ! empty($record->sponsors))
                    ->components([
                        TextEntry::make('sponsors')
                            ->visible(fn ($record) => ! empty($record->sponsors))
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) {
                                    return '';
                                }
                                $sponsors = is_array($state) ? $state : (json_decode($state, true) ?? []);
                                if (! is_array($sponsors) || empty($sponsors)) {
                                    return '';
                                }

                                $output = [];
                                if (is_iterable($sponsors)) {
                                    foreach ($sponsors as $sponsor) {
                                        if (is_array($sponsor) && ! empty($sponsor['name'])) {
                                            $line = "<strong>{$sponsor['name']}</strong>";
                                            if (! empty($sponsor['relationship'])) {
                                                $line .= " ({$sponsor['relationship']})";
                                            }
                                            $output[] = $line;
                                        }
                                    }
                                }

                                return ! empty($output) ? implode('<br />', $output) : '';
                            })
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Additional Notes')
                    ->icon('heroicon-o-chat-bubble-left')
                    ->columnSpanFull()
                    ->visible(fn ($record) => ! empty($record->notes))
                    ->components([
                        TextEntry::make('notes')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
