<?php

namespace App\Filament\Resources\FooterBlockTypes;

use App\Filament\Resources\FooterBlockTypes\Pages\CreateFooterBlockTypes;
use App\Filament\Resources\FooterBlockTypes\Pages\EditFooterBlockTypes;
use App\Filament\Resources\FooterBlockTypes\Pages\ListFooterBlockTypes;
use App\Filament\Resources\FooterBlockTypes\Schemas\FooterBlockTypesForm;
use App\Filament\Resources\FooterBlockTypes\Tables\FooterBlockTypesTable;
use App\Models\FooterBlockType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FooterBlockTypesResource extends Resource
{
    protected static ?string $model = FooterBlockType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FooterBlockTypesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FooterBlockTypesTable::configure($table);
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
            'index' => ListFooterBlockTypes::route('/'),
            'create' => CreateFooterBlockTypes::route('/create'),
            'edit' => EditFooterBlockTypes::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.footer_block_type.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.footer_block_type.plural');
    }
}
