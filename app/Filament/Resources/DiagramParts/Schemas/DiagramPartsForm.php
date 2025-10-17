<?php

namespace App\Filament\Resources\DiagramParts\Schemas;

use App\Rules\DiagramPartsPercentage;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DiagramPartsForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationFields = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationFields[] = TextInput::make("translations.{$locale}.title")
                ->label(__('forms.fields.title').' ('.strtoupper($locale).')')
                ->required();
        }

        return $schema->schema([
            Repeater::make('diagram_parts')
                ->label(__('forms.fields.diagram_parts'))
                ->schema([
                    ColorPicker::make('color')
                        ->label(__('forms.fields.color'))
                        ->required(),

                    TextInput::make('percent')
                        ->label(__('forms.fields.percent'))
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->required(),

                    Toggle::make('active')
                        ->label(__('forms.fields.active'))
                        ->default(true),

                    TextInput::make('sort_order')
                        ->label(__('forms.fields.sort_order'))
                        ->numeric()
                        ->default(0),

                    ...$translationFields,
                ])
                ->orderColumn('sort_order')
                ->defaultItems(1)
                ->addActionLabel(__('forms.actions.add_diagram_part'))
                ->itemLabel(fn (array $state): string => $state['translations'][app()->getLocale()]['title'] ?? $state['translations']['en']['title'] ?? __('forms.fields.diagram_part'))
                ->deleteAction(
                    fn ($action) => $action->requiresConfirmation()
                )
                ->collapsible()
                ->cloneable()
                ->rules([new DiagramPartsPercentage]),
        ]);
    }
}
