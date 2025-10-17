<?php

namespace App\Filament\Resources\FooterBlocks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FooterBlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('footerBlockType.title')
                    ->label(__('tables.columns.footer_block_type'))
                    ->formatStateUsing(fn ($state) => $state ?? '-'),

                TextColumn::make('translation.title')
                    ->label(__('tables.columns.title'))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('translations', function (Builder $query) use ($search) {
                            $query->where('title', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function ($query, $direction) {
                        $locale = app()->getLocale();

                        return $query->join('footer_block_translations as fbt', function ($join) use ($locale) {
                            $join->on('fbt.footer_block_id', '=', 'footer_blocks.id')
                                ->where('fbt.locale', '=', $locale);
                        })
                            ->select(['footer_blocks.*', 'fbt.title'])
                            ->orderBy('fbt.title', $direction);
                    }),

                ImageColumn::make('icon')
                    ->label(__('tables.columns.icon'))
                    ->disk('public')
                    ->square(),

                BooleanColumn::make('is_block_description')
                    ->label(__('tables.columns.is_block_description')),

                TextColumn::make('sort_order')
                    ->label(__('tables.columns.sort_order'))
                    ->sortable(),

                BooleanColumn::make('active')
                    ->label(__('tables.columns.active')),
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
