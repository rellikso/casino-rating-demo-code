<?php

namespace App\Filament\Resources\FooterBlocks;

use App\Filament\Resources\FooterBlocks\Pages\CreateFooterBlocks;
use App\Filament\Resources\FooterBlocks\Pages\EditFooterBlocks;
use App\Filament\Resources\FooterBlocks\Pages\ListFooterBlocks;
use App\Filament\Resources\FooterBlocks\Schemas\FooterBlocksForm;
use App\Filament\Resources\FooterBlocks\Tables\FooterBlocksTable;
use App\Models\FooterBlock;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FooterBlocksResource extends Resource
{
    protected static ?string $model = FooterBlock::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FooterBlocksForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FooterBlocksTable::configure($table);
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
            'index' => ListFooterBlocks::route('/'),
            'create' => CreateFooterBlocks::route('/create'),
            'edit' => EditFooterBlocks::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.footer_block.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.footer_block.plural');
    }
}
