<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Casino;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema as SchemaFacade;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        $translationTabs = [];
        $locales = config('languages');
        $booleanTypes = ['boolean', 'tinyint', 'bit'];

        if (is_array($locales)) {
            foreach ($locales as $locale) {
                $translationTabs[] = Tabs\Tab::make(ucfirst($locale))
                    ->schema([
                        TextInput::make("translations.{$locale}.name")
                            ->label(__('forms.fields.name'))
                            ->helperText(__('forms.helper_texts.dynamical_dates'))
                            ->required(),
                        TextInput::make("translations.{$locale}.slug")
                            ->label(__('forms.fields.slug'))
                            ->helperText(__('forms.helper_texts.dynamical_dates'))
                            ->required(),
                    ]);
            }
        }

        // список доступных колонок для фильтрации
        $filterableColumns = collect(SchemaFacade::getColumnListing('casinos'))
            ->reject(fn ($column) => in_array($column, [
                'id', 'name', 'slug', 'url', 'logo', 'photo',
                'shadow_color', 'icon', 'updated_at',
            ]))
            ->values()
            ->all();

        // список доступных связей
        $filterableRelations = [
            'providers' => __('forms.fields.providers'),
            'paymentSystems' => __('forms.fields.payment_systems'),
            'devices' => __('forms.fields.devices'),
            'games' => __('forms.fields.games'),
            'bonuses' => __('forms.fields.bonuses'),
            'blacklistReasons' => __('forms.fields.blacklist_reasons'),
            'affiliatePrograms' => __('forms.fields.affiliate_programs'),
            'similarCasinos' => __('forms.fields.similar_casinos'),
            'languages' => __('forms.fields.languages'),
        ];

        $columnsOptions = collect($filterableColumns)
            ->mapWithKeys(fn ($col) => ["col:{$col}" => __('forms.fields.'.$col)]);

        $relationsOptions = collect($filterableRelations)
            ->mapWithKeys(fn ($label, $key) => ["rel:{$key}" => $label]);

        return $schema
            ->components([
                Tabs::make('Translations')
                    ->tabs($translationTabs)
                    ->columnSpanFull(),

                FileUpload::make('icon')
                    ->label(__('forms.fields.icon'))
                    ->required()
                    ->rules(['image']),

                TextInput::make('sort_order')
                    ->label(__('forms.fields.sort_order'))
                    ->numeric()
                    ->default(0)
                    ->required(),

                Toggle::make('active')
                    ->label(__('forms.fields.active'))
                    ->default(true),

                // Группа фильтрации
                Group::make([
                    Select::make('filter_field')
                        ->label(__('forms.fields.filter_field'))
                        ->options($columnsOptions->merge($relationsOptions)->all())
                        ->reactive()
                        ->afterStateUpdated(function (callable $set) {
                            // Сбрасываем все варианты filter_value
                            $set('filter_value_column', null);
                            $set('filter_value_relation', []);
                            $set('filter_value_boolean', false);
                        }),

                    // --- Селект для колонок (одиночный выбор) ---
                    Select::make('filter_value_column')
                        ->label(__('forms.fields.filter_value'))
                        ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record) {
                                $component->state($record->filter_value);
                            }
                        })
                        ->visible(function (callable $get) use ($booleanTypes) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                            && ! in_array(
                                SchemaFacade::getColumnType('casinos', $column),
                                $booleanTypes,
                                true
                            ) && $column !== 'created_at';
                        }
                        )
                        ->options(function (callable $get) {
                            $f = $get('filter_field');
                            if (! $f || ! str_starts_with($f, 'col:')) {
                                return [];
                            }

                            $column = substr($f, 4);

                            return Casino::query()
                                ->whereNotNull($column)
                                ->select($column)
                                ->distinct()
                                ->orderBy($column)
                                ->pluck($column, $column)
                                ->filter()
                                ->all();
                        })
                        ->searchable()
                        ->required(function (callable $get) use ($booleanTypes) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                                && ! in_array(
                                    SchemaFacade::getColumnType('casinos', $column),
                                    $booleanTypes,
                                    true
                                )
                                && $column !== 'created_at';
                        }
                        ),

                    // --- Селект для отношений (множественный выбор) ---
                    Select::make('filter_value_relation')
                        ->label(__('forms.fields.filter_value'))
                        ->multiple() // всегда множественный для отношений
                        ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record) {
                                // если хранишь JSON в filter_value
                                $values = is_array($record->filter_value)
                                    ? $record->filter_value
                                    : json_decode($record->filter_value, true);

                                $component->state($values ?? []);
                            }
                        })
                        ->visible(fn (callable $get) => ($f = $get('filter_field')) && str_starts_with($f, 'rel:'))
                        ->options(function (callable $get) {
                            $f = $get('filter_field');
                            if (! $f || ! str_starts_with($f, 'rel:')) {
                                return [];
                            }

                            $relationName = substr($f, 4);
                            $relationInstance = (new Casino)->{$relationName}();

                            if (! $relationInstance instanceof Relation) {
                                return [];
                            }

                            $related = $relationInstance->getRelated();
                            $relatedTable = $related->getTable();
                            $displayColumn = null;

                            // Проверяем таблицу перевода
                            if ($relationName !== 'similarCasinos' && method_exists($related, 'translations')) {
                                $locale = app()->getLocale();
                                $translationRelated = $related->translations()->getRelated();
                                $translationTable = $translationRelated->getTable();

                                // ищем FK в таблице переводов, который оканчивается на '_id'
                                $translationKey = collect(SchemaFacade::getColumnListing($translationTable))
                                    ->first(fn ($col) => str_ends_with($col, '_id'));

                                if (! $translationKey) {
                                    // fallback на id, если вдруг нет FK
                                    $translationKey = $related->getKeyName();
                                }

                                $displayColumn = SchemaFacade::hasColumn($translationTable, 'name')
                                    ? 'name'
                                    : (SchemaFacade::hasColumn($translationTable, 'title') ? 'title' : $related->getKeyName());

                                return $related::query()
                                    ->join(
                                        $translationTable,
                                        $translationTable.'.'.$translationKey,
                                        '=',
                                        $related->getTable().'.'.$related->getKeyName()
                                    )
                                    ->where($translationTable.'.locale', $locale)
                                    ->orderBy($translationTable.'.'.$displayColumn)
                                    ->pluck($translationTable.'.'.$displayColumn, $relatedTable.'.'.$related->getKeyName())
                                    ->all();
                            }

                            // Без переводов
                            $displayColumn = SchemaFacade::hasColumn($related->getTable(), 'name')
                                ? 'name'
                                : (SchemaFacade::hasColumn($related->getTable(), 'title') ? 'title' : $related->getKeyName());

                            return $related::query()
                                ->orderBy($displayColumn)
                                ->pluck($displayColumn, $related->getKeyName())
                                ->all();
                        })
                        ->searchable()
                        ->required(fn (callable $get) => filled($get('filter_field'))),

                    Toggle::make('filter_value_boolean')
                        ->label(__('forms.fields.filter_value'))
                        ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record) {
                                $component->state((bool) $record->filter_value);
                            }
                        })
                        ->visible(function (callable $get) use ($booleanTypes) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                                && in_array(
                                    SchemaFacade::getColumnType('casinos', $column),
                                    $booleanTypes,
                                    true
                                );
                        }
                        )
                        ->required(function (callable $get) use ($booleanTypes) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                                && in_array(
                                    SchemaFacade::getColumnType('casinos', $column),
                                    $booleanTypes,
                                    true
                                );
                        }
                        )
                        ->rules([
                            function (callable $get) use ($booleanTypes) {
                                return function (string $attribute, $value, \Closure $fail) use ($get, $booleanTypes) {
                                    $f = $get('filter_field');
                                    $column = substr($f, 4);

                                    if (in_array(
                                        SchemaFacade::getColumnType('casinos', $column),
                                        $booleanTypes,
                                        true
                                    ) && $value === null) {
                                        $fail(__('validation.required'));
                                    }
                                };
                            },
                        ]),

                    DatePicker::make('filter_value_date')
                        ->label(__('forms.fields.created_at'))
                        ->afterStateHydrated(function ($component, $state, $record) {
                            if ($record) {
                                $component->state($record->filter_value);
                            }
                        })
                        ->visible(function (callable $get) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                                && $column === 'created_at';
                        }
                        )
                        ->required(function (callable $get) {
                            $f = $get('filter_field');
                            $column = substr($f, 4);

                            return str_starts_with($f, 'col:')
                                && $column === 'created_at';
                        }
                        ),

                ])->columns(2),
            ])
            ->columns(1);
    }
}
