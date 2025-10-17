<?php

namespace App\Filament\Resources\FooterBlockTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FooterBlockTypesTable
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

                        return $query->join('footer_block_type_translations as fbtt', function ($join) use ($locale) {
                            $join->on('fbtt.footer_block_type_id', '=', 'footer_block_types.id')
                                ->where('fbtt.locale', '=', $locale);
                        })
                            ->select(['footer_block_types.*', 'fbtt.title'])
                            ->orderBy('fbtt.title', $direction);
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
