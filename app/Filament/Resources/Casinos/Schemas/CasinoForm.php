<?php

namespace App\Filament\Resources\Casinos\Schemas;

use App\Models\Badge;
use App\Models\BlacklistingReason;
use App\Models\Contra;
use App\Models\Device;
use App\Models\Game;
use App\Models\Owner;
use App\Models\PaymentSystem;
use App\Models\Platform;
use App\Models\Pro;
use App\Models\Provider;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class CasinoForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');

        foreach ($locales as $locale) {
            $translationTabs[] = Tab::make(ucfirst($locale))
                ->schema([
                    TextInput::make("translations.{$locale}.bonus_title")->label(__('forms.fields.bonus_title'))->columnSpanFull(),
                    RichEditor::make('translations.'.$locale.'.about')
                        ->label(__('forms.fields.about')),
                    RichEditor::make('translations.'.$locale.'.payments')
                        ->label(__('forms.fields.payments')),
                    RichEditor::make('translations.'.$locale.'.withdrawals')
                        ->label(__('forms.fields.withdrawals')),
                    RichEditor::make('translations.'.$locale.'.bonuses')
                        ->label(__('forms.fields.bonuses_section')),
                    RichEditor::make('translations.'.$locale.'.games')
                        ->label(__('forms.fields.games_section')),
                    RichEditor::make('translations.'.$locale.'.customer_support')
                        ->label(__('forms.fields.customer_support')),
                ])
                ->columns(2);
        }

        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('forms.fields.name'))
                    ->required(),

                TextInput::make('slug')
                    ->label(__('forms.fields.slug'))
                    ->required(),

                TextInput::make('url')
                    ->label('URL')
                    ->url()
                    ->required(),

                TextInput::make('min_deposit')
                    ->label(__('forms.fields.min_deposit'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['min:0']),

                FileUpload::make('logo')
                    ->label(__('forms.fields.logo'))
                    ->required()
                    ->rules(['image'])
                    ->columnSpanFull(),

                FileUpload::make('photo')
                    ->label(__('forms.fields.photo'))
                    ->required()
                    ->rules(['image']),

                FileUpload::make('icon')
                    ->label(__('forms.fields.icon'))
                    ->required()
                    ->rules(['image']),

                ColorPicker::make('shadow_color')
                    ->label(__('forms.fields.shadow_color'))
                    ->columnSpanFull(),

                TextInput::make('wagering')
                    ->label(__('forms.fields.wagering'))
                    ->numeric()
                    ->required()
                    ->rules(['between:0,100']),

                TextInput::make('rating_editors')
                    ->label(__('forms.fields.rating_editors'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['between:1,5']),

                TextInput::make('rating_speed')
                    ->label(__('forms.fields.rating_speed'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['between:1,5']),

                TextInput::make('rating_reliability')
                    ->label(__('forms.fields.rating_reliability'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['between:1,5']),

                TextInput::make('payout_min')
                    ->label(__('forms.fields.payout_min'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['min:0']),

                TextInput::make('payout_max')
                    ->label(__('forms.fields.payout_max'))
                    ->numeric()
                    ->step(0.01)
                    ->required(),

                TextInput::make('min_withdrawal')
                    ->label(__('forms.fields.min_withdrawal'))
                    ->numeric()
                    ->step(0.01)
                    ->required()
                    ->rules(['min:0']),

                TextInput::make('max_withdrawal')
                    ->label(__('forms.fields.max_withdrawal'))
                    ->numeric()
                    ->step(0.01)
                    ->required(),

                TextInput::make('win_rate')
                    ->label(__('forms.fields.win_rate'))
                    ->numeric()
                    ->required()
                    ->rules(['between:0,100']),

                TextInput::make('games_number')
                    ->label(__('forms.fields.games_number'))
                    ->regex('/^\d+\+?$/'),

                Toggle::make('is_blacklisted')
                    ->label(__('forms.fields.is_blacklisted'))
                    ->reactive()
                    ->rules(['boolean']),

                Select::make('blacklist_reasons')
                    ->label(__('forms.fields.blacklisting_reason'))
                    ->multiple()
                    ->relationship('blacklistReasons', 'id')
                    ->getOptionLabelFromRecordUsing(function ($record) {
                        return $record->translations
                            ->where('locale', app()->getLocale())
                            ->first()
                            ?->title;
                    })
                    ->searchable()
                    ->preload()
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
                    ->requiredIf('is_blacklisted', 1)
                    ->rules(fn (callable $get) => (int) $get('is_blacklisted') === 1
                        ? ['array', 'min:1']
                        : ['prohibited']
                    ),

                Toggle::make('bount_bonuses')
                    ->label(__('forms.fields.bount_bonuses'))
                    ->rules(['boolean']),

                Toggle::make('for_highrollers')
                    ->label(__('forms.fields.for_highrollers'))
                    ->rules(['boolean']),

                Toggle::make('mobile_version')
                    ->label(__('forms.fields.mobile_version'))
                    ->rules(['boolean']),

                Toggle::make('affiliate_program')
                    ->label(__('forms.fields.affiliate_program'))
                    ->rules(['boolean']),

                Toggle::make('bookmaker')
                    ->label(__('forms.fields.bookmaker'))
                    ->rules(['boolean']),

                Tabs::make('Casino Information')
                    ->tabs([
                        Tabs\Tab::make(__('forms.fields.basic_information'))->schema([
                            Select::make('providers')
                                ->label(__('forms.fields.providers'))
                                ->multiple()
                                ->relationship('providers', 'title')
                                ->options(Provider::all()->pluck('title', 'id')),

                            Select::make('payment_systems')
                                ->label(__('forms.fields.payment_systems'))
                                ->multiple()
                                ->relationship('paymentSystems', 'title')
                                ->options(PaymentSystem::all()->pluck('title', 'id')),

                            Select::make('devices')
                                ->label(__('forms.fields.devices'))
                                ->multiple()
                                ->relationship('devices', 'title')
                                ->options(Device::all()->pluck('title', 'id')),

                            Select::make('platform_id')
                                ->label(__('forms.fields.platform'))
                                ->relationship('platform', 'title')
                                ->getOptionLabelUsing(function ($value): ?string {
                                    return Platform::query()
                                        ->where('platforms.id', $value)
                                        ->value('platforms.title');
                                })
                                ->createOptionForm(function () {
                                    return [
                                        TextInput::make('title')
                                            ->label(__('forms.fields.title'))
                                            ->required(),
                                    ];
                                })
                                ->createOptionUsing(function (array $data) {
                                    $platform = Platform::create([
                                        'title' => $data['title'],
                                    ]);

                                    return $platform->id;
                                }),

                            Select::make('games')
                                ->label(__('forms.fields.games'))
                                ->multiple()
                                ->relationship('games', 'title')
                                ->options(Game::all()->pluck('title', 'id')),

                            // Note: Bonuses relationship has been changed from many-to-many to one-to-many
                            // This field has been removed as bonuses now belong to a single casino

                            Select::make('similar_casinos')
                                ->label(__('forms.fields.similar_casinos'))
                                ->multiple()
                                ->relationship('similarCasinos', 'name', fn (Builder $query, $get) => $query->where('casinos.id', '!=', $get('id')))
                                ->searchable()
                                ->preload(),

                            Select::make('languages')
                                ->label(__('forms.fields.languages'))
                                ->multiple()
                                ->relationship('languages', 'iso3')
                                ->searchable()
                                ->preload(),

                            Select::make('currencies')
                                ->label(__('forms.fields.currencies'))
                                ->multiple()
                                ->relationship('currencies', 'iso3')
                                ->searchable()
                                ->preload(),

                            Select::make('pros')
                                ->label(__('forms.fields.pros'))
                                ->multiple()
                                ->relationship('pros', 'id', fn (Builder $query) => $query->with('translations'))
                                ->getOptionLabelFromRecordUsing(function ($record) {
                                    return $record->translations
                                        ->where('locale', app()->getLocale())
                                        ->first()
                                        ?->name ?? '—';
                                })
                                ->searchable()
                                ->preload()
                                ->getSearchResultsUsing(function (string $search) {
                                    $locale = app()->getLocale();

                                    return Pro::query()
                                        ->active()
                                        ->select('pros.id', 'pro_translations.name')
                                        ->join('pro_translations', 'pro_translations.pro_id', '=', 'pros.id')
                                        ->where('pro_translations.locale', $locale)
                                        ->where('pro_translations.name', 'like', "%{$search}%")
                                        ->ordered()
                                        ->limit(50)
                                        ->pluck('pro_translations.name', 'pros.id');
                                })
                                ->getOptionLabelUsing(function ($value): ?string {
                                    $locale = app()->getLocale();

                                    return Pro::query()
                                        ->active()
                                        ->join('pro_translations', 'pro_translations.pro_id', '=', 'pros.id')
                                        ->where('pro_translations.locale', $locale)
                                        ->where('pros.id', $value)
                                        ->ordered()
                                        ->value('pro_translations.name');
                                })
                                ->createOptionForm(function () use ($locales) {
                                    // собираем табы для форм (FormTab), не Schema\Tab
                                    $tabs = [];
                                    foreach ($locales as $locale) {
                                        $tabs[] = Tab::make(strtoupper($locale))
                                            ->schema([
                                                TextInput::make("translations.{$locale}.name")
                                                    ->label(__('forms.fields.name'))
                                                    ->required(),
                                            ]);
                                    }

                                    return [
                                        // Оборачиваем Tab[] в FormTabs
                                        Tabs::make(__('forms.tabs.translations'))
                                            ->tabs($tabs),

                                        TextInput::make('sort_order')
                                            ->label(__('forms.fields.sort_order'))
                                            ->numeric()
                                            ->default(0),

                                        Toggle::make('active')
                                            ->label(__('forms.fields.active'))
                                            ->default(true),
                                    ];
                                })
                                ->createOptionUsing(function (array $data) use ($locales) {
                                    $pro = Pro::create([
                                        'sort_order' => $data['sort_order'] ?? 0,
                                        'active' => $data['active'] ?? true,
                                    ]);

                                    foreach ($locales as $locale) {
                                        $pro->translations()->create([
                                            'locale' => $locale,
                                            'name' => $data['translations'][$locale]['name'],
                                        ]);
                                    }

                                    return $pro->id;
                                }),

                            Select::make('contras')
                                ->label(__('forms.fields.contras'))
                                ->multiple()
                                ->relationship('contras', 'id', fn (Builder $query) => $query->with('translations'))
                                ->getOptionLabelFromRecordUsing(function ($record) {
                                    return $record->translations
                                        ->where('locale', app()->getLocale())
                                        ->first()
                                        ?->name ?? '—';
                                })
                                ->searchable()
                                ->preload()
                                ->getSearchResultsUsing(function (string $search) {
                                    $locale = app()->getLocale();

                                    return Contra::query()
                                        ->active()
                                        ->select('contras.id', 'contra_translations.name')
                                        ->join('contra_translations', 'contra_translations.contra_id', '=', 'contras.id')
                                        ->where('contra_translations.locale', $locale)
                                        ->where('contra_translations.name', 'like', "%{$search}%")
                                        ->ordered()
                                        ->limit(50)
                                        ->pluck('contra_translations.name', 'contras.id');
                                })
                                ->getOptionLabelUsing(function ($value): ?string {
                                    $locale = app()->getLocale();

                                    return Contra::query()
                                        ->active()
                                        ->join('contra_translations', 'contra_translations.contra_id', '=', 'contras.id')
                                        ->where('contra_translations.locale', $locale)
                                        ->where('contras.id', $value)
                                        ->ordered()
                                        ->value('contra_translations.name');
                                })
                                ->createOptionForm(function () use ($locales) {
                                    // собираем табы для форм (FormTab), не Schema\Tab
                                    $tabs = [];
                                    foreach ($locales as $locale) {
                                        $tabs[] = Tab::make(strtoupper($locale))
                                            ->schema([
                                                TextInput::make("translations.{$locale}.name")
                                                    ->label(__('forms.fields.name'))
                                                    ->required(),
                                            ]);
                                    }

                                    return [
                                        // Оборачиваем Tab[] в FormTabs
                                        Tabs::make('Translations')
                                            ->tabs($tabs),

                                        TextInput::make('sort_order')
                                            ->label(__('forms.fields.sort_order'))
                                            ->numeric()
                                            ->default(0),

                                        Toggle::make('active')
                                            ->label(__('forms.fields.active'))
                                            ->default(true),
                                    ];
                                })
                                ->createOptionUsing(function (array $data) use ($locales) {

                                    $contra = Contra::create([
                                        'sort_order' => $data['sort_order'] ?? 0,
                                        'active' => $data['active'] ?? true,
                                    ]);

                                    foreach ($locales as $locale) {
                                        $contra->translations()->create([
                                            'locale' => $locale,
                                            'name' => $data['translations'][$locale]['name'],
                                        ]);
                                    }

                                    return $contra->id;
                                }),

                            Select::make('badges')
                                ->label(__('forms.fields.badges'))
                                ->multiple()
                                ->relationship(
                                    name: 'badges',
                                    titleAttribute: 'id',
                                    modifyQueryUsing: fn (Builder $query) => $query->with('translations')
                                )
                                ->getOptionLabelFromRecordUsing(function ($record) {
                                    return $record->translations
                                        ->where('locale', app()->getLocale())
                                        ->first()
                                        ?->title ?? '—';
                                })
                                ->searchable()
                                ->preload()
                                ->getSearchResultsUsing(function (string $search) {
                                    return Badge::query()
                                        ->whereHas('translations', fn (Builder $q) => $q->where('title', 'like', "%{$search}%"))
                                        ->with('translations')
                                        ->get()
                                        ->mapWithKeys(fn ($badge) => [
                                            $badge->id => $badge->translations
                                                ->where('locale', app()->getLocale())
                                                ->first()
                                                ?->title,
                                        ]);
                                }),

                            Select::make('owner_id')
                                ->label(__('forms.fields.owner'))
                                ->relationship('owner', 'name')
                                ->searchable()
                                ->preload()
                                ->createOptionForm([
                                    TextInput::make('name')
                                        ->label(__('forms.fields.name'))
                                        ->required(),
                                    TextInput::make('sort_order')
                                        ->label(__('forms.fields.sort_order'))
                                        ->numeric()
                                        ->default(0),
                                    Toggle::make('active')
                                        ->label(__('forms.fields.active'))
                                        ->default(true),
                                ])
                                ->createOptionUsing(function (array $data) {
                                    return Owner::create($data)->id;
                                }),
                        ]),
                        ...$translationTabs,
                    ])
                    ->columnSpanFull(),
            ]);
    }
}