<?php

namespace App\Filament\Resources\MassSchedules;

use App\Filament\Resources\MassSchedules\Pages\ListMassSchedules;
use App\Filament\Resources\MassSchedules\Schemas\MassScheduleForm;
use App\Filament\Resources\MassSchedules\Schemas\MassScheduleInfolist;
use App\Filament\Resources\MassSchedules\Tables\MassSchedulesTable;
use App\Models\MassSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MassScheduleResource extends Resource
{
    protected static ?string $model = MassSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $recordTitleAttribute = 'day_of_week';

    protected static ?string $navigationLabel = 'Mass Schedules';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return MassScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MassScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MassSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMassSchedules::route('/'),
        ];
    }
}
