<?php

namespace App\Filament\Resources\Parishioners;

use App\Filament\Resources\Parishioners\Pages\ListParishioners;
use App\Filament\Resources\Parishioners\Schemas\ParishionerForm;
use App\Filament\Resources\Parishioners\Schemas\ParishionerInfolist;
use App\Filament\Resources\Parishioners\Tables\ParishionersTable;
use App\Models\Parishioner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ParishionerResource extends Resource
{
    protected static ?string $model = Parishioner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'first_name';

    protected static ?string $navigationLabel = 'Parishioners';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ParishionerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ParishionerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParishionersTable::configure($table);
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
            'index' => ListParishioners::route('/'),
        ];
    }
}
