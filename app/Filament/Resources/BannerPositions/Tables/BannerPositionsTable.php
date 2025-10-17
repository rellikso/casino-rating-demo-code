<?php

namespace App\Filament\Resources\BannerPositions\Tables;

use App\Models\BannerPosition;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BannerPositionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('slug')
                    ->label(__('tables.columns.slug'))
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label(__('tables.columns.name'))
                    ->getStateUsing(function (BannerPosition $record) {
                        $translation = $record->translations
                            ->where('locale', app()->getLocale())
                            ->first();

                        return $translation ? $translation->name : $record->slug;
                    })
                    ->sortable(),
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
            ->defaultSort('created_at', 'desc');
    }
}
