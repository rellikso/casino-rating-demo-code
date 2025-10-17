<?php

namespace App\Filament\Resources\Contras;

use App\Filament\Resources\Contras\Pages\CreateContra;
use App\Filament\Resources\Contras\Pages\EditContra;
use App\Filament\Resources\Contras\Pages\ListContras;
use App\Filament\Resources\Contras\Schemas\ContraForm;
use App\Filament\Resources\Contras\Tables\ContrasTable;
use App\Models\Contra;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ContraResource extends Resource
{
    protected static ?string $model = Contra::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMinusCircle;

    public static function form(Schema $schema): Schema
    {
        return ContraForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContrasTable::configure($table);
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
            'index' => ListContras::route('/'),
            'create' => CreateContra::route('/create'),
            'edit' => EditContra::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.contra.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.contra.plural');
    }
}
