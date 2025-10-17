<?php

namespace App\Filament\Resources\BlacklistReasons;

use App\Filament\Resources\BlacklistReasons\Pages\CreateBlacklistReasons;
use App\Filament\Resources\BlacklistReasons\Pages\EditBlacklistReasons;
use App\Filament\Resources\BlacklistReasons\Pages\ListBlacklistReasons;
use App\Filament\Resources\BlacklistReasons\Schemas\BlacklistReasonsForm;
use App\Filament\Resources\BlacklistReasons\Tables\BlacklistReasonsTable;
use App\Models\BlacklistingReason;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BlacklistReasonsResource extends Resource
{
    protected static ?string $model = BlacklistingReason::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return BlacklistReasonsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BlacklistReasonsTable::configure($table);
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
            'index' => ListBlacklistReasons::route('/'),
            'create' => CreateBlacklistReasons::route('/create'),
            'edit' => EditBlacklistReasons::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.blacklisting_reason.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.blacklisting_reason.plural');
    }
}
