<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Booking;
use App\Models\Parishioner;
use App\Models\SacramentConfig;
use Carbon\Carbon;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Parishioner & Sacrament Information')
                    ->icon('heroicon-o-user-group')
                    ->description('Select parishioner and sacrament type')
                    ->components([
                        Select::make('parishioner_id')
                            ->label('Parishioner')
                            ->native(false)
                            ->relationship('parishioner', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn (Parishioner $record): string => "{$record->full_name} ({$record->email})")
                            ->searchable(['first_name', 'last_name', 'email'])
                            ->required()
                            ->preload(),

                        Select::make('sacrament_config_id')
                            ->label('Sacrament Type')
                            ->native(false)
                            ->relationship('sacramentConfig', 'sacrament_type')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->sacrament_display_name)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                // Reset dependent fields
                                $set('requested_date', null);
                                $set('time_slot', null);

                                if ($state) {
                                    $config = SacramentConfig::find($state);
                                    if ($config && $config->pricing) {
                                        $pricing = $config->pricing;

                                        // Set default amount based on sacrament type
                                        if ($config->sacrament_type === 'wedding' && isset($pricing['both_not_taga_langkaan'])) {
                                            $set('amount', $pricing['both_not_taga_langkaan']);
                                        } elseif ($config->sacrament_type === 'confirmation' && isset($pricing['amount'])) {
                                            $set('amount', $pricing['amount']);
                                        } elseif (isset($pricing['amount'])) {
                                            $set('amount', $pricing['amount']);
                                        } else {
                                            $set('amount', null);
                                        }
                                    }
                                }
                            }),
                    ]),

                Section::make('Booking Details')
                    ->icon('heroicon-o-calendar')
                    ->description('Date, time, and number of attendees')
                    ->components([
                        DatePicker::make('requested_date')
                            ->label('Requested Date')
                            ->native(false)
                            ->required()
                            ->minDate(now())
                            ->maxDate(now()->addYear())
                            ->disabledDates(fn (Get $get) => self::getDisabledDates($get('sacrament_config_id')))
                            ->helperText(fn (Get $get) => self::getDateHelperText($get('sacrament_config_id')))
                            ->live(),

                        TextInput::make('number_of_people')
                            ->label('Number of People')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->maxValue(200),

                        Select::make('time_slot')
                            ->label('Time Slot')
                            ->native(false)
                            ->options(fn (Get $get) => self::getTimeSlotOptions($get('sacrament_config_id'), $get('requested_date')))
                            ->live()
                            ->helperText(fn (Get $get) => self::getTimeSlotHelperText($get('sacrament_config_id'), $get('requested_date'), $get('time_slot'))),
                    ])
                    ->columns(3),

                Section::make('Sacrament Specific Information - Baptism (Binyag)')
                    ->icon('heroicon-o-information-circle')
                    ->visible(function (Get $get): bool {
                        $configId = $get('sacrament_config_id');
                        if (! $configId) {
                            return false;
                        }
                        $config = SacramentConfig::find($configId);

                        return $config && $config->sacrament_type === 'binyag';
                    })
                    ->components([
                        TextInput::make('sacrament_specific_data.child_name')
                            ->label("Child's Full Name")
                            ->required()
                            ->maxLength(255),

                        DatePicker::make('sacrament_specific_data.birth_date')
                            ->label('Birth Date')
                            ->required()
                            ->native(false)
                            ->maxDate(now()),

                        Textarea::make('sacrament_specific_data.godparents')
                            ->label('Godparents Information')
                            ->required()
                            ->rows(3)
                            ->maxLength(500),
                    ]),

                Section::make('Sacrament Specific Information - Wedding (Kasal)')
                    ->icon('heroicon-o-heart')
                    ->visible(function (Get $get): bool {
                        $configId = $get('sacrament_config_id');
                        if (! $configId) {
                            return false;
                        }
                        $config = SacramentConfig::find($configId);

                        return $config && $config->sacrament_type === 'wedding';
                    })
                    ->components([
                        TextInput::make('sacrament_specific_data.bride_name')
                            ->label("Bride's Full Name")
                            ->required()
                            ->maxLength(255),

                        Checkbox::make('sacrament_specific_data.bride_taga_langkaan')
                            ->label('Bride is Taga Langkaan')
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateWeddingFee($set, $get)),

                        TextInput::make('sacrament_specific_data.groom_name')
                            ->label("Groom's Full Name")
                            ->required()
                            ->maxLength(255),

                        Checkbox::make('sacrament_specific_data.groom_taga_langkaan')
                            ->label('Groom is Taga Langkaan')
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::calculateWeddingFee($set, $get)),
                    ]),

                Section::make('Sacrament Configuration & Policies')
                    ->icon('heroicon-o-information-circle')
                    ->description('Sacrament requirements, allowed days, available times, and policies')
                    ->visible(fn (Get $get) => (bool) $get('sacrament_config_id'))
                    ->components([
                        \Filament\Schemas\Components\View::make('filament.schemas.sacrament-config-display')
                            ->viewData([
                                'config' => fn (Get $get) => $get('sacrament_config_id') ? SacramentConfig::find($get('sacrament_config_id')) : null,
                            ]),
                    ]),

                Section::make('Sponsors & Requirements')
                    ->icon('heroicon-o-document')
                    ->description('Add sponsors and upload required documents')
                    ->components([
                        Repeater::make('sponsors')
                            ->label('Sponsors/Ninong/Ninang')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Name')
                                    ->maxLength(255),
                                TextInput::make('relationship')
                                    ->label('Relationship')
                                    ->placeholder('e.g., Ninong, Ninang, Best Man')
                                    ->maxLength(255),
                                TextInput::make('contact')
                                    ->label('Contact')
                                    ->placeholder('Phone or Email')
                                    ->maxLength(255),
                            ])
                            ->columns(3)
                            ->collapsed()
                            ->defaultItems(0)
                            ->addActionLabel('Add Sponsor'),

                        Textarea::make('notes')
                            ->label('Additional Notes / Special Requests')
                            ->hint('Any additional notes, special requests, or remarks about this booking')
                            ->rows(3)
                            ->maxLength(1000),
                    ]),

                Section::make('Status & Payment')
                    ->icon('heroicon-o-banknotes')
                    ->description('Booking status and payment information')
                    ->components([
                        Select::make('status')
                            ->native(false)
                            ->options([
                                'pending' => 'Pending',
                                'accepted' => 'Accepted',
                                'rejected' => 'Rejected',
                                'cancelled' => 'Cancelled',
                                'rescheduled' => 'Rescheduled',
                            ])
                            ->default('pending')
                            ->required()
                            ->live(),

                        TextInput::make('amount')
                            ->label('Amount')
                            ->numeric()
                            ->prefix('₱')
                            ->step(0.01),

                        Select::make('payment_status')
                            ->native(false)
                            ->options([
                                'unpaid' => 'Unpaid',
                                'paid_on_site' => 'Paid On-Site',
                            ])
                            ->default('unpaid')
                            ->live(),

                        TextInput::make('onsite_receipt_number')
                            ->label('Receipt Number')
                            ->visible(fn (Get $get): bool => $get('payment_status') === 'paid_on_site')
                            ->maxLength(255),

                        Textarea::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->visible(fn (Get $get): bool => $get('status') === 'rejected')
                            ->rows(2)
                            ->maxLength(1000),

                        Textarea::make('cancellation_reason')
                            ->label('Cancellation Reason')
                            ->visible(fn (Get $get): bool => $get('status') === 'cancelled')
                            ->rows(2)
                            ->maxLength(1000),
                    ]),
            ]);
    }

    /**
     * Get allowed days for a sacrament config
     */
    private static function getAllowedDays(?int $configId): array
    {
        if (! $configId) {
            return [];
        }

        $config = SacramentConfig::find($configId);
        if (! $config || ! isset($config->booking_policies['allowed_days'])) {
            return [];
        }

        return collect($config->booking_policies['allowed_days'])->map(fn ($d) => (int) $d)->toArray();
    }

    /**
     * Get the maximum booking date for a sacrament config
     */
    private static function getMaxBookingDate(?int $configId): ?Carbon
    {
        if (! $configId) {
            return now()->addYear();
        }

        $config = SacramentConfig::find($configId);
        if ($config && isset($config->booking_policies['max_future_booking_months'])) {
            $months = $config->booking_policies['max_future_booking_months'];

            return now()->addMonths($months);
        }

        return now()->addYear();
    }

    /**
     * Get disabled dates based on sacrament allowed days
     */
    private static function getDisabledDates(?int $configId): array
    {
        if (! $configId) {
            return [];
        }

        $config = SacramentConfig::find($configId);
        if (! $config || ! isset($config->booking_policies['allowed_days'])) {
            return [];
        }

        $allowedDays = collect($config->booking_policies['allowed_days'])->map(fn ($d) => (int) $d)->toArray();
        $disabledDates = [];

        // Get next 400 days and disable those not in allowed days
        for ($i = 0; $i < 400; $i++) {
            $date = now()->addDays($i);
            if (! in_array($date->dayOfWeek, $allowedDays)) {
                $disabledDates[] = $date->format('Y-m-d');
            }
        }

        return $disabledDates;
    }

    /**
     * Get helper text for date field showing allowed days
     */
    private static function getDateHelperText(?int $configId): ?string
    {
        if (! $configId) {
            return null;
        }

        $config = SacramentConfig::find($configId);
        if (! $config || ! isset($config->booking_policies['allowed_days'])) {
            return null;
        }

        $dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $allowedDays = collect($config->booking_policies['allowed_days'])
            ->map(fn ($d) => $dayNames[(int) $d])
            ->join(', ', ' and ');

        return "Available on: {$allowedDays}";
    }

    /**
     * Get time slot options dynamically from config or defaults
     */
    private static function getTimeSlotOptions(?int $configId, ?string $requestedDate): array
    {
        if (! $configId) {
            return [];
        }

        $config = SacramentConfig::find($configId);
        if (! $config) {
            return [];
        }

        // Wedding-specific slots
        if ($config->sacrament_type === 'wedding') {
            if (! $requestedDate) {
                return [];
            }

            $date = Carbon::parse($requestedDate);
            $availableSlots = Booking::getAvailableWeddingSlots($date);

            if (empty($availableSlots)) {
                return ['unavailable' => '⚠️ All slots booked for this date'];
            }

            return $availableSlots;
        }

        // Get time slots from sacrament config's available_times
        if (isset($config->available_times) && is_array($config->available_times)) {
            $times = [];
            foreach ($config->available_times as $time) {
                if (is_array($time) && isset($time['time'])) {
                    // Use label if available, otherwise format the time
                    $label = $time['label'] ?? Carbon::parse($time['time'])->format('g:i A');
                    // Only include if marked as available
                    if (! isset($time['is_available']) || $time['is_available']) {
                        $times[$time['time']] = $label;
                    }
                }
            }

            if (! empty($times)) {
                return $times;
            }
        }

        // Default time slots if none configured
        return [
            '06:00' => '6:00 AM',
            '07:00' => '7:00 AM',
            '08:00' => '8:00 AM',
            '09:00' => '9:00 AM',
            '10:00' => '10:00 AM',
            '11:00' => '11:00 AM',
            '12:00' => '12:00 PM',
            '14:00' => '2:00 PM',
            '15:00' => '3:00 PM',
            '16:00' => '4:00 PM',
            '17:00' => '5:00 PM',
        ];
    }

    /**
     * Get helper text for time slot field
     */
    private static function getTimeSlotHelperText(?int $configId, ?string $requestedDate, ?string $selectedSlot): ?string
    {
        if (! $configId || ! $requestedDate) {
            return null;
        }

        $config = SacramentConfig::find($configId);
        if (! $config) {
            return null;
        }

        if ($config->sacrament_type === 'wedding') {
            $date = Carbon::parse($requestedDate);
            $availableSlots = Booking::getAvailableWeddingSlots($date);

            if (empty($availableSlots)) {
                return '⚠️ No slots available for this date';
            }

            return 'Select a time slot for the wedding ceremony';
        }

        return null;
    }

    /**
     * Calculate wedding fee based on taga_langkaan status
     */
    private static function calculateWeddingFee(Set $set, Get $get): void
    {
        $brideTagaLangkaan = $get('sacrament_specific_data.bride_taga_langkaan') ?? false;
        $groomTagaLangkaan = $get('sacrament_specific_data.groom_taga_langkaan') ?? false;

        $config = SacramentConfig::where('sacrament_type', 'wedding')->first();
        if (! $config || ! $config->pricing) {
            return;
        }

        $pricing = $config->pricing;

        // Calculate fee based on taga_langkaan status
        if ($brideTagaLangkaan && $groomTagaLangkaan) {
            $amount = $pricing['both_taga_langkaan'] ?? 3000;
        } elseif ($brideTagaLangkaan || $groomTagaLangkaan) {
            $amount = $pricing['one_taga_langkaan'] ?? 4000;
        } else {
            $amount = $pricing['both_not_taga_langkaan'] ?? 5000;
        }

        $set('amount', $amount);
    }
}
