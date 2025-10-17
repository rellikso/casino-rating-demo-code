<?php

namespace App\Filament\Resources\Bonuses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BonusesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('translation.title')
                    ->label(__('tables.columns.title'))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('translations', function (Builder $query) use ($search) {
                            $query->where('title', 'like', "%{$search}%");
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
                TextColumn::make('promocode')->label(__('tables.columns.promocode'))->searchable()->sortable(),
                TextColumn::make('casino.name')->label(__('tables.columns.casino'))->searchable(),
                TextColumn::make('max_amount')->label(__('tables.columns.max_amount'))->money('USD')->sortable(),
                TextColumn::make('wagering')->label(__('tables.columns.wagering'))->suffix('x')->sortable(),
                TextColumn::make('freespins')->label(__('tables.columns.freespins'))->sortable(),
                ToggleColumn::make('in_stories_presence')->label(__('tables.columns.in_stories_presence')),
                TextColumn::make('likes_count')->label(__('tables.columns.likes_count'))->sortable(),
                TextColumn::make('expires_at')->label(__('tables.columns.expires_at'))->dateTime()->sortable(),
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
