<?php

namespace App\Filament\Resources\AffiliatePrograms;

use App\Filament\Resources\AffiliatePrograms\Schemas\AffiliateProgramForm;
use App\Filament\Resources\AffiliatePrograms\Tables\AffiliateProgramsTable;
use App\Models\AffiliateProgram;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AffiliateProgramResource extends Resource
{
    protected static ?string $model = AffiliateProgram::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    public static function form(Schema $schema): Schema
    {
        return AffiliateProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AffiliateProgramsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.affiliate_program.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.affiliate_program.plural');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAffiliatePrograms::route('/'),
            'create' => Pages\CreateAffiliateProgram::route('/create'),
            'edit' => Pages\EditAffiliateProgram::route('/{record}/edit'),
        ];
    }
}
