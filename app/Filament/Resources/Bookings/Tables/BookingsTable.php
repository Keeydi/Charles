<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use App\Notifications\BookingAcceptedNotification;
use App\Notifications\BookingCancelledNotification;
use App\Services\PdfService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Notification as MailNotification;
use Illuminate\Support\Facades\Mail;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
TextColumn::make('parishioner.full_name')
    ->label('Parishioner')
    ->searchable(['first_name', 'last_name'])
    ->sortable(query: function ($query, $direction) {
        return $query->orderBy(
            \App\Models\Parishioner::select('first_name')
                ->whereColumn('parishioners.id', 'bookings.parishioner_id'),
            $direction
        );
    })
    ->weight(FontWeight::Medium),

                TextColumn::make('sacramentConfig.display_name')
                    ->label('Sacrament')
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                TextColumn::make('requested_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('time_slot')
                    ->label('Time')
                    ->formatStateUsing(fn ($state) => $state ? date('g:i A', strtotime($state)) : '—'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                        'cancelled' => 'gray',
                        'rescheduled' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'warning',
                        'paid_on_site' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('PHP')
                    ->placeholder('Not Paid')
                    ->sortable(),

                TextColumn::make('cancellation_status')
                    ->label('Request')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Cancellation Requested',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        default => '',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'accepted' => 'Accepted',
                        'rejected' => 'Rejected',
                        'cancelled' => 'Cancelled',
                        'rescheduled' => 'Rescheduled',
                    ])
                    ->multiple(),

                SelectFilter::make('sacrament_config_id')
                    ->label('Sacrament')
                    ->relationship('sacramentConfig', 'sacrament_type')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->sacrament_display_name)
                    ->multiple(),

                SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => 'Unpaid',
                        'paid_on_site' => 'Paid On-Site',
                    ])
                    ->multiple(),

                SelectFilter::make('cancellation_status')
                    ->label('Cancellation Status')
                    ->options([
                        'pending' => 'Pending Review',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->multiple(),

                Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('created_from')
                            ->label('Created from'),
                        \Filament\Forms\Components\DatePicker::make('created_until')
                            ->label('Created until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->slideOver(),
                // EditAction::make()
                //     ->modalWidth('7xl')
                //     ->slideOver(),

                ActionGroup::make([
                    Action::make('accept')
                        ->label('Accept')
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (Booking $record): bool => $record->status === 'pending')
                        ->action(function (Booking $record): void {
                            $record->update([
                                'status' => 'accepted',
                                'processed_at' => now(),
                                'processed_by' => auth()->id(),
                            ]);

                            // Email parishioner & admin about acceptance - send immediately
                            try {
                                // Reload parishioner relationship to ensure email is available
                                $record->load('parishioner');
                                
                                if ($record->parishioner && !empty($record->parishioner->email)) {
                                    \Log::info('Sending acceptance email to parishioner', [
                                        'booking_id' => $record->id,
                                        'parishioner_id' => $record->parishioner->id,
                                        'parishioner_email' => $record->parishioner->email,
                                        'parishioner_name' => $record->parishioner->full_name,
                                    ]);
                                    
                                    // Send immediately without queue
                                    $notification = new BookingAcceptedNotification($record);
                                    $record->parishioner->notifyNow($notification);
                                    
                                    \Log::info('Acceptance email sent successfully to parishioner', [
                                        'booking_id' => $record->id,
                                        'email' => $record->parishioner->email,
                                    ]);
                                } else {
                                    \Log::warning('Cannot send acceptance email - parishioner or email missing', [
                                        'booking_id' => $record->id,
                                        'has_parishioner' => $record->parishioner ? 'yes' : 'no',
                                        'parishioner_email' => $record->parishioner?->email ?? 'N/A',
                                    ]);
                                }

                                $adminEmail = config('mail.from.address');
                                if ($adminEmail) {
                                    \Log::info('Sending acceptance email to admin', [
                                        'booking_id' => $record->id,
                                        'admin_email' => $adminEmail,
                                    ]);
                                    
                                    // Send immediately without queue
                                    $notification = new BookingAcceptedNotification($record);
                                    MailNotification::route('mail', $adminEmail)->notifyNow($notification);
                                    
                                    \Log::info('Acceptance email sent successfully to admin', [
                                        'booking_id' => $record->id,
                                        'email' => $adminEmail,
                                    ]);
                                }
                            } catch (\Exception $e) {
                                \Log::error('Failed to send acceptance email', [
                                    'booking_id' => $record->id,
                                    'parishioner_email' => $record->parishioner?->email ?? 'N/A',
                                    'admin_email' => config('mail.from.address'),
                                    'error' => $e->getMessage(),
                                    'trace' => $e->getTraceAsString()
                                ]);
                            }

                            Notification::make()
                                ->title('Booking Accepted')
                                ->body('Email notifications have been sent to the parishioner and admin.')
                                ->success()
                                ->send();
                        }),

                    Action::make('reject')
                        ->label('Reject')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->visible(fn (Booking $record): bool => $record->status === 'pending')
                        ->form([
                            Textarea::make('rejection_reason')
                                ->label('Rejection Reason')
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (Booking $record, array $data): void {
                            $record->update([
                                'status' => 'rejected',
                                'rejection_reason' => $data['rejection_reason'],
                                'processed_at' => now(),
                                'processed_by' => auth()->id(),
                            ]);

                            Notification::make()
                                ->title('Booking Rejected')
                                ->danger()
                                ->send();
                        }),

                    Action::make('set_paid')
                        ->label('Set to Paid')
                        ->color('success')
                        ->icon('heroicon-o-check')
                        ->visible(fn (Booking $record): bool => $record->status === 'accepted' && $record->payment_status === 'unpaid')
                        ->form([
                            TextInput::make('onsite_receipt_number')
                                ->label('Receipt Number')
                                ->required(),
                            TextInput::make('amount')
                                ->label('Amount Paid')
                                ->numeric()
                                ->prefix('₱')
                                ->required(),
                        ])
                        ->action(function (Booking $record, array $data): void {
                            $record->update([
                                'payment_status' => 'paid_on_site',
                                'onsite_receipt_number' => $data['onsite_receipt_number'],
                                'amount' => $data['amount'],
                                'payment_date' => now(),
                            ]);

                            Notification::make()
                                ->title('Payment Status Updated')
                                ->body('Booking marked as paid on-site with amount ₱' . number_format($data['amount'], 2) . '.')
                                ->success()
                                ->send();
                        }),

                    Action::make('record_payment')
                        ->label('Record Payment')
                        ->color('success')
                        ->visible(fn (Booking $record): bool => $record->status === 'accepted' && $record->payment_status === 'unpaid')
                        ->form([
                            TextInput::make('onsite_receipt_number')
                                ->label('Receipt Number')
                                ->required(),
                            TextInput::make('amount')
                                ->label('Amount Paid')
                                ->numeric()
                                ->prefix('₱')
                                ->required(),
                        ])
                        ->action(function (Booking $record, array $data): void {
                            $record->update([
                                'payment_status' => 'paid_on_site',
                                'onsite_receipt_number' => $data['onsite_receipt_number'],
                                'amount' => $data['amount'],
                                'payment_date' => now(),
                            ]);

                            Notification::make()
                                ->title('Payment Recorded')
                                ->success()
                                ->send();
                        }),

                    Action::make('download_booking_receipt')
                        ->label('Download Receipt')
                        ->color('info')
                        ->action(function (Booking $record) {
                            $pdfService = new PdfService;

                            return $pdfService->downloadBookingReceipt($record);
                        }),

                    Action::make('download_payment_receipt')
                        ->label('Payment Receipt')
                        ->color('success')
                        ->visible(fn (Booking $record): bool => $record->payment_status === 'paid_on_site')
                        ->action(function (Booking $record) {
                            $pdfService = new PdfService;

                            return $pdfService->downloadPaymentReceipt($record);
                        }),

                    Action::make('view_cancellation_request')
                        ->label('View Cancellation Request')
                        ->color('warning')
                        ->icon('heroicon-o-eye')
                        ->visible(fn (Booking $record): bool => $record->cancellation_status === 'pending')
                        ->modalHeading('Cancellation Request')
                        ->modalWidth('md')
                        ->infolist([
                            Section::make('Booking Information')
                                ->schema([
                                    TextEntry::make('parishioner.full_name')
                                        ->label('Parishioner'),

                                    TextEntry::make('sacramentConfig.sacrament_display_name')
                                        ->label('Sacrament'),

                                    TextEntry::make('requested_date')
                                        ->label('Booking Date')
                                        ->date('M d, Y'),

                                    TextEntry::make('time_slot')
                                        ->label('Booking Time')
                                        ->formatStateUsing(fn ($state) => $state ? date('g:i A', strtotime($state)) : '—'),
                                ]),

                            Section::make('Cancellation Request')
                                ->schema([
                                    TextEntry::make('cancellation_requested_at')
                                        ->label('Requested On')
                                        ->dateTime('M d, Y \a\t g:i A'),

                                    TextEntry::make('cancellation_request_reason')
                                        ->label('Request Reason')
                                        ->default('No reason provided'),

                                    TextEntry::make('parishioner.full_name')
                                        ->label('Requested By'),
                                ]),
                        ])
                        ->modalCancelActionLabel('Close')
                        ->modalSubmitAction(false),

                    Action::make('mark_cancelled')
                        ->label('Mark as Cancelled')
                        ->color('danger')
                        ->icon('heroicon-o-check')
                        ->visible(fn (Booking $record): bool => $record->cancellation_status === 'pending')
                        ->requiresConfirmation()
                        ->action(function (Booking $record): void {
                            $record->update([
                                'status' => 'cancelled',
                                'cancellation_status' => 'approved',
                                'cancellation_approved_at' => now(),
                                'cancellation_approved_by' => auth()->id(),
                            ]);

                            // Email parishioner & admin about cancellation - send immediately
                            try {
                                if ($record->parishioner && $record->parishioner->email) {
                                    $record->parishioner->notifyNow(
                                        new BookingCancelledNotification($record, 'parishioner')
                                    );
                                }

                                $adminEmail = config('mail.from.address');
                                if ($adminEmail) {
                                    MailNotification::route('mail', $adminEmail)
                                        ->notifyNow(new BookingCancelledNotification($record, 'admin'));
                                }
                            } catch (\Exception $e) {
                                \Log::error('Failed to send cancellation email', [
                                    'booking_id' => $record->id,
                                    'error' => $e->getMessage()
                                ]);
                            }

                            Notification::make()
                                ->title('Booking Cancelled')
                                ->body('The booking has been marked as cancelled.')
                                ->success()
                                ->send();
                        }),

                    Action::make('approve_cancellation')
                        ->label('Approve Cancellation')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->visible(fn (Booking $record): bool => $record->cancellation_status === 'pending')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('cancellation_approval_reason')
                                ->label('Approval Reason (Optional)')
                                ->rows(2),
                        ])
                        ->action(function (Booking $record, array $data): void {
                            $record->approveCancellation(
                                auth()->id(),
                                $data['cancellation_approval_reason'] ?? ''
                            );

                            // Email parishioner & admin about cancellation approval - send immediately
                            try {
                                if ($record->parishioner && $record->parishioner->email) {
                                    $record->parishioner->notifyNow(
                                        new BookingCancelledNotification($record, 'parishioner')
                                    );
                                }

                                $adminEmail = config('mail.from.address');
                                if ($adminEmail) {
                                    MailNotification::route('mail', $adminEmail)
                                        ->notifyNow(new BookingCancelledNotification($record, 'admin'));
                                }
                            } catch (\Exception $e) {
                                \Log::error('Failed to send cancellation approval email', [
                                    'booking_id' => $record->id,
                                    'error' => $e->getMessage()
                                ]);
                            }

                            Notification::make()
                                ->title('Cancellation Approved')
                                ->body('The cancellation request has been approved.')
                                ->success()
                                ->send();
                        }),

                    Action::make('reject_cancellation')
                        ->label('Reject Cancellation')
                        ->color('danger')
                        ->icon('heroicon-o-x-circle')
                        ->visible(fn (Booking $record): bool => $record->cancellation_status === 'pending')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('cancellation_approval_reason')
                                ->label('Rejection Reason')
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (Booking $record, array $data): void {
                            $record->rejectCancellation(
                                auth()->id(),
                                $data['cancellation_approval_reason']
                            );

                            Notification::make()
                                ->title('Cancellation Rejected')
                                ->body('The cancellation request has been rejected.')
                                ->danger()
                                ->send();
                        }),
                ])
                    ->tooltip('More actions'),
            ])
            ->toolbarActions([
                Action::make('download_monthly_report')
                    ->label('Download Monthly Report (PDF)')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    ->form([
                        Select::make('month')
                            ->label('Month')
                            ->options([
                                1 => 'January',
                                2 => 'February',
                                3 => 'March',
                                4 => 'April',
                                5 => 'May',
                                6 => 'June',
                                7 => 'July',
                                8 => 'August',
                                9 => 'September',
                                10 => 'October',
                                11 => 'November',
                                12 => 'December',
                            ])
                            ->default(now()->month)
                            ->required(),
                        TextInput::make('year')
                            ->label('Year')
                            ->numeric()
                            ->default(now()->year)
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        return redirect()->route('admin.bookings.monthly-report', [
                            'year' => (int) $data['year'],
                            'month' => (int) $data['month'],
                        ]);
                    }),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),

                    BulkAction::make('accept_selected')
                        ->label('Accept Selected')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                if ($record->status === 'pending') {
                                    $record->update([
                                        'status' => 'accepted',
                                        'processed_at' => now(),
                                        'processed_by' => auth()->id(),
                                    ]);

                                    // Email parishioner & admin about acceptance - send immediately
                                    try {
                                        if ($record->parishioner && $record->parishioner->email) {
                                            // Send immediately without queue
                                            $notification = new BookingAcceptedNotification($record);
                                            $record->parishioner->notifyNow($notification);
                                        }

                                        $adminEmail = config('mail.from.address');
                                        if ($adminEmail) {
                                            // Send immediately without queue
                                            $notification = new BookingAcceptedNotification($record);
                                            MailNotification::route('mail', $adminEmail)->notifyNow($notification);
                                        }
                                    } catch (\Exception $e) {
                                        \Log::error('Failed to send acceptance email', [
                                            'booking_id' => $record->id,
                                            'error' => $e->getMessage(),
                                            'trace' => $e->getTraceAsString()
                                        ]);
                                    }
                                }
                            });

                            Notification::make()
                                ->title('Selected bookings accepted')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->groups([
                Group::make('status')
                    ->label('Status')
                    ->collapsible(),
                Group::make('sacrament_type')
                    ->label('Sacrament Type')
                    ->collapsible(),
            ])
            ->persistFiltersInSession()
            ->persistSortInSession();
    }
}
