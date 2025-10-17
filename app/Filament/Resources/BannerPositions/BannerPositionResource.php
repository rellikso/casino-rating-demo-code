<?php

namespace App\Filament\Resources\BannerPositions;

use App\Filament\Resources\BannerPositions\Pages\CreateBannerPosition;
use App\Filament\Resources\BannerPositions\Pages\EditBannerPosition;
use App\Filament\Resources\BannerPositions\Pages\ListBannerPositions;
use App\Filament\Resources\BannerPositions\Schemas\BannerPositionForm;
use App\Filament\Resources\BannerPositions\Tables\BannerPositionsTable;
use App\Models\BannerPosition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BannerPositionResource extends Resource
{
    protected static ?string $model = BannerPosition::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    public static function form(Schema $schema): Schema
    {
        return BannerPositionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannerPositionsTable::configure($table);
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
            'index' => ListBannerPositions::route('/'),
            'create' => CreateBannerPosition::route('/create'),
            'edit' => EditBannerPosition::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.banner_position.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.banner_position.plural');
    }
}
