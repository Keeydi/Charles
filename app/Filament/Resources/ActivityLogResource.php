<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static ?string $navigationLabel = 'Activity Logs';

    protected static ?int $navigationSort = 99;

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                // Eager load causer relationship to avoid N+1 queries
                return $query->with('causer');
            })
            ->columns([
                TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->since()
                    ->description(fn ($record) => $record->created_at->format('M j, Y g:i A')),
                TextColumn::make('causer_type')
                    ->label('User')
                    ->formatStateUsing(fn (ActivityLog $record) => $record->causer_name)
                    ->description(fn (ActivityLog $record) => static::getCauserDescription($record))
                    ->searchable(query: function ($query, $search) {
                        return $query->whereHasMorph('causer', [\App\Models\User::class, \App\Models\Parishioner::class], function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('first_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Action')
                    ->searchable()
                    ->wrap()
                    ->limit(50),
                TextColumn::make('action')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'primary' => 'viewed_page',
                        'success' => 'created',
                        'warning' => 'updated',
                        'danger' => 'deleted',
                        'info' => 'restored',
                    ])
                    ->searchable(),
                TextColumn::make('subject_type')
                    ->label('Subject')
                    ->formatStateUsing(fn (ActivityLog $record) => $record->subject_name)
                    ->description(fn (ActivityLog $record) => $record->subject_type ? class_basename($record->subject_type) : '-')
                    ->wrap()
                    ->limit(30),
                TextColumn::make('url')
                    ->label('URL')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('method')
                    ->label('Method')
                    ->badge()
                    ->colors([
                        'primary' => 'GET',
                        'success' => 'POST',
                        'warning' => 'PUT',
                        'info' => 'PATCH',
                        'danger' => 'DELETE',
                    ])
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Action Type')
                    ->options(fn () => ActivityLog::query()
                        ->select('action')
                        ->distinct()
                        ->orderBy('action')
                        ->pluck('action', 'action')
                        ->toArray()),
                SelectFilter::make('causer_type')
                    ->label('User Type')
                    ->options([
                        \App\Models\User::class => 'Admin/Staff',
                        \App\Models\Parishioner::class => 'Parishioner',
                    ]),
                SelectFilter::make('admin_role')
                    ->label('Admin Role')
                    ->query(function ($query, $data) {
                        if (!empty($data['value'])) {
                            return $query->whereHasMorph('causer', [\App\Models\User::class], function ($q) use ($data) {
                                $q->role($data['value']);
                            });
                        }
                        return $query;
                    })
                    ->options([
                        'super_admin' => 'Super Admin',
                        'admin' => 'Admin',
                    ])
                    ->visible(fn () => auth()->user()?->hasAnyRole(['super_admin', 'admin'])),
                SelectFilter::make('method')
                    ->label('HTTP Method')
                    ->options([
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'PATCH' => 'PATCH',
                        'DELETE' => 'DELETE',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // Auto-refresh every 30 seconds
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();

        // Only show for admins with super_admin or admin role
        return $user && method_exists($user, 'hasRole') && $user->hasAnyRole(['super_admin', 'admin']);
    }

    protected static function getCauserDescription(ActivityLog $record): string
    {
        if (!$record->causer_type) {
            return 'System';
        }
        
        $type = class_basename($record->causer_type);
        
        // Add role information for User model
        if ($record->causer instanceof \App\Models\User && $record->causer) {
            $roles = $record->causer->getRoleNames()->toArray();
            if (!empty($roles)) {
                return $type . ' (' . implode(', ', $roles) . ')';
            }
        }
        
        return $type;
    }
}


