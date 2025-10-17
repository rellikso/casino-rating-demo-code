<?php

namespace App\Filament\Resources\Pros;

use App\Filament\Resources\Pros\Pages\CreatePro;
use App\Filament\Resources\Pros\Pages\EditPro;
use App\Filament\Resources\Pros\Pages\ListPros;
use App\Filament\Resources\Pros\Schemas\ProForm;
use App\Filament\Resources\Pros\Tables\ProsTable;
use App\Models\Pro;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProResource extends Resource
{
    protected static ?string $model = Pro::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPlusCircle;

    public static function form(Schema $schema): Schema
    {
        return ProForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProsTable::configure($table);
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
            'index' => ListPros::route('/'),
            'create' => CreatePro::route('/create'),
            'edit' => EditPro::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.pro.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.pro.plural');
    }
}
