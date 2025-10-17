<?php

namespace App\Filament\Resources\FrequentlyAskedQuestions;

use App\Filament\Resources\FrequentlyAskedQuestions\Pages\CreateFrequentlyAskedQuestions;
use App\Filament\Resources\FrequentlyAskedQuestions\Pages\EditFrequentlyAskedQuestions;
use App\Filament\Resources\FrequentlyAskedQuestions\Pages\ListFrequentlyAskedQuestions;
use App\Filament\Resources\FrequentlyAskedQuestions\Schemas\FrequentlyAskedQuestionsForm;
use App\Filament\Resources\FrequentlyAskedQuestions\Tables\FrequentlyAskedQuestionsTable;
use App\Models\FrequentlyAskedQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FrequentlyAskedQuestionsResource extends Resource
{
    protected static ?string $model = FrequentlyAskedQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    public static function form(Schema $schema): Schema
    {
        return FrequentlyAskedQuestionsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FrequentlyAskedQuestionsTable::configure($table);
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
            'index' => ListFrequentlyAskedQuestions::route('/'),
            'create' => CreateFrequentlyAskedQuestions::route('/create'),
            'edit' => EditFrequentlyAskedQuestions::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('resources.frequently_asked_question.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('resources.frequently_asked_question.plural');
    }
}
