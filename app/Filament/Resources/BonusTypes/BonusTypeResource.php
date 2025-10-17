<?php

namespace App\Filament\Resources\BonusTypes;

use App\Filament\Resources\BonusTypes\Pages\CreateBonusType;
use App\Filament\Resources\BonusTypes\Pages\EditBonusType;
use App\Filament\Resources\BonusTypes\Pages\ListBonusTypes;
use App\Filament\Resources\BonusTypes\Schemas\BonusTypeForm;
use App\Filament\Resources\BonusTypes\Tables\BonusTypesTable;
use App\Models\BonusType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BonusTypeResource extends Resource
{
    protected static ?string $model = BonusType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function form(Schema $schema): Schema
    {
        return BonusTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BonusTypesTable::configure($table);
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
            'index' => ListBonusTypes::route('/'),
            'create' => CreateBonusType::route('/create'),
            'edit' => EditBonusType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.bonus_type.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.bonus_type.plural');
    }
}
