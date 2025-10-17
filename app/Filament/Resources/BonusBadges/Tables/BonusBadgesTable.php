<?php

namespace App\Filament\Resources\BonusBadges\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BonusBadgesTable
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

                        return $query->join('bonus_badge_translations as brt', function ($join) use ($locale) {
                            $join->on('brt.bonus_badge_id', '=', 'bonus_badges.id')
                                ->where('brt.locale', '=', $locale);
                        })
                            ->select(['bonus_badges.*', 'brt.title'])
                            ->orderBy('brt.title', $direction);
                    }),

                ToggleColumn::make('active')
                    ->label(__('tables.columns.active')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
