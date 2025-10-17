<?php

namespace App\Filament\Resources\Banners\Tables;

use App\Models\Banner;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('position.name')
                    ->label(__('tables.columns.position'))
                    ->getStateUsing(function (Banner $record) {
                        $translation = $record->position->translations
                            ->where('locale', app()->getLocale())
                            ->first();

                        return $translation ? $translation->name : $record->position->name;
                    })
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search) {
                        return $query->whereHas('position.translations', function (Builder $query) use ($search) {
                            $query->where('name', 'like', "%{$search}%");
                        });
                    }),

                TextColumn::make('casino.name')
                    ->label(__('tables.columns.casino'))
                    ->sortable()
                    ->searchable(),

                ImageColumn::make('image')
                    ->label(__('tables.columns.image'))
                    ->disk('public')
                    ->square(),

                TextColumn::make('expires_at')
                    ->label(__('tables.columns.expires_at'))
                    ->dateTime()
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
