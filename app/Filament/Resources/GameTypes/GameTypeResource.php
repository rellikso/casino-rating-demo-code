<?php

namespace App\Filament\Resources\GameTypes;

use App\Filament\Resources\GameTypes\Pages\CreateGameType;
use App\Filament\Resources\GameTypes\Pages\EditGameType;
use App\Filament\Resources\GameTypes\Pages\ListGameTypes;
use App\Filament\Resources\GameTypes\Schemas\GameTypeForm;
use App\Filament\Resources\GameTypes\Tables\GameTypesTable;
use App\Models\GameType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GameTypeResource extends Resource
{
    protected static ?string $model = GameType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function form(Schema $schema): Schema
    {
        return GameTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GameTypesTable::configure($table);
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
            'index' => ListGameTypes::route('/'),
            'create' => CreateGameType::route('/create'),
            'edit' => EditGameType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.game_type.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.game_type.plural');
    }
}
