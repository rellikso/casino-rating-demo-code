<?php

namespace App\Filament\Resources\AffiliatePrograms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AffiliateProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('casino.name')->label(__('tables.columns.casino'))->sortable()->searchable(),
                TextColumn::make('translation.name')
                    ->label(__('tables.columns.name'))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('translations', function (Builder $query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function ($query, $direction) {
                        $locale = app()->getLocale();

                        return $query->join('bonus_translations as bt', function ($join) use ($locale) {
                            $join->on('bt.bonus_id', '=', 'bonuses.id')
                                ->where('bt.locale', '=', $locale);
                        })
                            ->select(['bonuses.*', 'bt.title'])
                            ->orderBy('bt.title', $direction);
                    }),
                IconColumn::make('negative_balance')->boolean()->label(__('tables.columns.negative_balance')),
                TextColumn::make('rating_overall')->label(__('tables.columns.rating_overall'))->sortable(),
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
