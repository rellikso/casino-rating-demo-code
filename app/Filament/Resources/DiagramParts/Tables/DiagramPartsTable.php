<?php

namespace App\Filament\Resources\DiagramParts\Tables;

use App\Models\DiagramPart;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DiagramPartsTable
{
    public static function configure(Table $table): Table
    {
        // Since we're using a repeater form approach, we'll modify the table query
        // to show a single record that represents all diagram parts
        return $table
            ->query(DiagramPart::limit(1)) // Show only one record in the table
            ->columns([
                TextColumn::make('title')
                    ->label(__('tables.columns.diagram_parts_title'))
                    ->formatStateUsing(function () {
                        $totalPercent = DiagramPart::where('active', true)->sum('percent');
                        $activeCount = DiagramPart::where('active', true)->count();

                        return __('tables.columns.diagram_parts_summary', [
                            'count' => $activeCount,
                            'percent' => $totalPercent,
                        ]);
                    })
                    ->html(),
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
