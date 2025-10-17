<?php

namespace App\Filament\Resources\BonusBadges;

use App\Filament\Resources\BonusBadges\Pages\CreateBonusBadge;
use App\Filament\Resources\BonusBadges\Pages\EditBonusBadge;
use App\Filament\Resources\BonusBadges\Pages\ListBonusBadges;
use App\Filament\Resources\BonusBadges\Schemas\BonusBadgeForm;
use App\Filament\Resources\BonusBadges\Tables\BonusBadgesTable;
use App\Models\BonusBadge;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BonusBadgeResource extends Resource
{
    protected static ?string $model = BonusBadge::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    public static function form(Schema $schema): Schema
    {
        return BonusBadgeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BonusBadgesTable::configure($table);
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
            'index' => ListBonusBadges::route('/'),
            'create' => CreateBonusBadge::route('/create'),
            'edit' => EditBonusBadge::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.bonus_badge.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.bonus_badge.plural');
    }
}
