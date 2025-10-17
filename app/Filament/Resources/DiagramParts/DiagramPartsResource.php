<?php

namespace App\Filament\Resources\DiagramParts;

use App\Filament\Resources\DiagramParts\Pages\CreateDiagramParts;
use App\Filament\Resources\DiagramParts\Pages\EditDiagramParts;
use App\Filament\Resources\DiagramParts\Pages\ListDiagramParts;
use App\Filament\Resources\DiagramParts\Schemas\DiagramPartsForm;
use App\Filament\Resources\DiagramParts\Tables\DiagramPartsTable;
use App\Models\DiagramPart;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DiagramPartsResource extends Resource
{
    protected static ?string $model = DiagramPart::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DiagramPartsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DiagramPartsTable::configure($table);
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
            'index' => ListDiagramParts::route('/'),
            'create' => CreateDiagramParts::route('/create'),
            'edit' => EditDiagramParts::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.diagram_part.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.diagram_part.plural');
    }
}
