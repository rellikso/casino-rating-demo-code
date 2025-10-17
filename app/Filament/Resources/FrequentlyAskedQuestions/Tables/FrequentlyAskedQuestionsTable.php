<?php

namespace App\Filament\Resources\FrequentlyAskedQuestions\Tables;

use App\Models\FrequentlyAskedQuestion;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FrequentlyAskedQuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')
                    ->label(__('tables.columns.question'))
                    ->getStateUsing(function (FrequentlyAskedQuestion $record) {
                        $translation = $record->translations
                            ->where('locale', app()->getLocale())
                            ->first();

                        return $translation?->question ?? $record->translations->first()?->question ?? '';
                    })
                    ->searchable(query: function ($query, string $search) {
                        return $query->whereHas('translations', function ($query) use ($search) {
                            $query->where('question', 'like', "%{$search}%");
                        });
                    }),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
