<?php

namespace App\Filament\Resources\AffiliatePrograms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class AffiliateProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.name")->label(__('forms.fields.name'))->required(),
                    TextInput::make("translations.{$locale}.slug")->label(__('forms.fields.slug'))->required(),
                    TextInput::make("translations.{$locale}.payment_term")->label(__('forms.fields.payment_term')),
                    TextInput::make("translations.{$locale}.reporting_period")->label(__('forms.fields.reporting_period')),
                    TextInput::make("translations.{$locale}.hold")->label(__('forms.fields.hold'))
                        ->columnSpanFull(),
                    RichEditor::make("translations.{$locale}.about_description")->label(__('forms.fields.about_description')),
                    RichEditor::make("translations.{$locale}.commission_description")->label(__('forms.fields.commission_description')),
                    RichEditor::make("translations.{$locale}.tools_description")->label(__('forms.fields.tools_description')),
                    RichEditor::make("translations.{$locale}.referral_description")->label(__('forms.fields.referral_description')),
                    RichEditor::make("translations.{$locale}.payouts_description")->label(__('forms.fields.payouts_description'))
                        ->columnSpanFull(),
                ])->columns(2);
        }

        return $schema->schema([
            FileUpload::make('logo')->label(__('forms.fields.logo'))
                ->rules(['image'])
                ->columnSpanFull(),

            Tabs::make('Translations')
                ->label(__('forms.fields.translations'))
                ->tabs($translationTabs)
                ->columnSpanFull(),
            Select::make('casino_id')
                ->relationship('casino', 'name')
                ->label(__('forms.fields.casino'))
                ->searchable()
                ->preload()
                ->columnSpanFull()
                ->required(),
            TextInput::make('rating_overall')->label(__('forms.fields.rating_overall'))->numeric()->step(0.1),
            TextInput::make('rating_reliability')->label(__('forms.fields.rating_reliability'))->numeric()->step(0.1),
            TextInput::make('rating_profitability')->label(__('forms.fields.rating_profitability'))->numeric()->step(0.1),
            TextInput::make('rating_support')->label(__('forms.fields.rating_support'))->numeric()->step(0.1),
            TextInput::make('rating_promotional_tools')->label(__('forms.fields.rating_promotional_tools'))->numeric()->step(0.1),
            TextInput::make('year_of_creation')->label(__('forms.fields.year_of_creation'))->numeric(),
            TextInput::make('min_withdrawal')->label(__('forms.fields.min_withdrawal'))->numeric()->step(0.01),
            Toggle::make('negative_balance')->label(__('forms.fields.negative_balance')),
            Toggle::make('promo_materials')->label(__('forms.fields.promo_materials')),
            Toggle::make('lead_generation_tracking')->label(__('forms.fields.lead_generation_tracking')),
            Toggle::make('deps_stat')->label(__('forms.fields.deps_stat')),
        ])->columns(2);
    }
}
