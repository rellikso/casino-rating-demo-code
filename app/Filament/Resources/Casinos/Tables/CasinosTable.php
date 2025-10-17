<?php

namespace App\Filament\Resources\Casinos\Tables;

use App\Models\Badge;
use App\Models\BlacklistingReason;
use App\Models\Casino;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CasinosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('tables.columns.name'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                TextColumn::make('platform.title')
                    ->label('Platform')
                    ->searchable(isIndividual: true)
                    ->sortable(),
                /*ToggleColumn::make('is_blacklisted')
                    ->label(__('forms.fields.is_blacklisted'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                TextColumn::make('blacklist_reason_titles')
                    ->label(__('forms.fields.blacklisting_reason'))
                    ->badge()
                    ->html()
                    ->sortable()
                    ->searchable(
                        isIndividual: true,
                        query: fn (Builder $query, string $search) =>
                        $query->whereHas('blacklistReasons.translations', fn ($q) =>
                        $q
                            ->where('title', 'like', "%{$search}%")
                        )
                    ),*/
                ToggleColumn::make('bount_bonuses')
                    ->label(__('forms.fields.bount_bonuses'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                ToggleColumn::make('for_highrollers')
                    ->label(__('forms.fields.for_highrollers'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                ToggleColumn::make('mobile_version')
                    ->label(__('forms.fields.mobile_version'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                ToggleColumn::make('affiliate_program')
                    ->label(__('forms.fields.affiliate_program'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
                ToggleColumn::make('bookmaker')
                    ->label(__('forms.fields.bookmaker'))
                    ->searchable(isIndividual: true)
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('editBlacklistReasons')
                    ->label(__('forms.actions.edit_reasons'))
                    ->form([
                        Toggle::make('is_blacklisted')
                            ->label(__('forms.fields.is_blacklisted'))
                            ->reactive()
                            ->rules(['boolean']),
                        Select::make('blacklistReasons')
                            ->label(__('forms.fields.blacklisting_reason'))
                            ->multiple()
                            ->relationship('blacklistReasons')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->translation()->first()?->title)
                            ->preload()
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                return BlacklistingReason::query()
                                    ->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$search}%")
                                    )
                                    ->with('translations')
                                    ->get()
                                    ->mapWithKeys(fn ($blacklistingReason) => [
                                        $blacklistingReason->id => $blacklistingReason->translations
                                            ->where('locale', app()->getLocale())
                                            ->first()
                                            ?->title,
                                    ]);
                            })
                            ->requiredIf('is_blacklisted', true)
                            ->rules(fn (callable $get) => (int) $get('is_blacklisted') === 1
                                ? ['array', 'min:1']
                                : ['prohibited']),
                    ])
                    ->fillForm(fn (Casino $record): array => [
                        'is_blacklisted' => $record->is_blacklisted,
                        'blacklistReasons' => $record->blacklistReasons->pluck('id')->toArray(),
                    ])
                    ->action(function (Casino $record, array $data): void {
                        $record->update(['is_blacklisted' => $data['is_blacklisted']]);
                    }),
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