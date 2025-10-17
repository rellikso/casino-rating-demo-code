<?php

namespace App\Filament\Resources\Bonuses\Schemas;

use App\Models\Casino;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class BonusForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.title")->label(__('forms.fields.title'))->required(),
                    TextInput::make("translations.{$locale}.slug")->label(__('forms.fields.slug')),
                    RichEditor::make("translations.{$locale}.description")->label(__('forms.fields.description')),
                ]);

        }

        return $schema->schema([
            TextInput::make('promocode')
                ->label(__('forms.fields.promocode'))
                ->required(),
            Select::make('casino_id')
                ->label(__('forms.fields.casino'))
                ->relationship('casino', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->rule(function () {
                    return function (string $attribute, $value, Closure $fail) {
                        $casino = Casino::with('translations')->find($value);

                        if (! $casino) {
                            return;
                        }

                        $hasShadowColor = ! empty($casino->shadow_color);
                        $hasBonusTitle = $casino->translations->contains(
                            fn ($translation) => ! empty($translation->bonus_title)
                        );

                        if (! $hasShadowColor || ! $hasBonusTitle) {
                            $fail(__('forms.messages.casino_data_missing'));
                        }
                    };
                })
                ->getOptionLabelFromRecordUsing(function ($record) {
                    // Check if casino has shadow_color and bonus_title
                    $hasShadowColor = ! empty($record->shadow_color);
                    $hasBonusTitle = $record->translations->contains(function ($translation) {
                        return ! empty($translation->bonus_title);
                    });

                    $label = $record->name;
                    if (! $hasShadowColor || ! $hasBonusTitle) {
                        $label .= ' ('.__('forms.messages.casino_data_missing_short').')';
                    }

                    return $label;
                }),
            TextInput::make('max_amount')
                ->label(__('forms.fields.max_amount'))
                ->numeric()
                ->step(0.01)
                ->minValue(0),
            TextInput::make('wagering')
                ->label(__('forms.fields.wagering'))
                ->numeric()
                ->step(0.01)
                ->rules(['between:0,100']),
            TextInput::make('freespins')
                ->label(__('forms.fields.freespins'))
                ->integer()
                ->minValue(0),
            Toggle::make('in_stories_presence')
                ->label(__('forms.fields.in_stories_presence'))
                ->reactive(),
            FileUpload::make('story_image')
                ->label(__('forms.fields.story_image'))
                ->image()
                ->required(fn (callable $get) => $get('in_stories_presence')),
            TextInput::make('likes_count')
                ->label(__('forms.fields.likes_count'))
                ->integer()
                ->minValue(0)
                ->default(0)
                ->readOnly(),
            DatePicker::make('expires_at')
                ->label(__('forms.fields.expires_at'))
                ->nullable(),

            Select::make('bonus_types')
                ->label(__('forms.fields.bonus_type'))
                ->relationship('bonusType', 'name')
                ->getOptionLabelFromRecordUsing(function ($record) {
                    return $record->name;
                })
                ->searchable()
                ->preload(),
            Tabs::make(__('forms.fields.translations'))
                ->tabs($translationTabs)
                ->columnSpanFull(),
        ]);
    }
}
