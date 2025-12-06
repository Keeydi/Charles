<?php

namespace App\Filament\Resources\SacramentConfigs;

use App\Filament\Resources\SacramentConfigs\Pages\ListSacramentConfigs;
use App\Filament\Resources\SacramentConfigs\Schemas\SacramentConfigForm;
use App\Filament\Resources\SacramentConfigs\Schemas\SacramentConfigInfolist;
use App\Filament\Resources\SacramentConfigs\Tables\SacramentConfigsTable;
use App\Models\SacramentConfig;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SacramentConfigResource extends Resource
{
    protected static ?string $model = SacramentConfig::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'sacrament_type';

    protected static ?string $navigationLabel = 'Sacrament Config';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return SacramentConfigForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SacramentConfigInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SacramentConfigsTable::configure($table);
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
            'index' => ListSacramentConfigs::route('/'),
        ];
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->role === 'SuperAdmin' ?? false;
    }
}
