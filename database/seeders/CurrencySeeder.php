<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\CurrencyTranslation;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clear existing currencies and related data
        \DB::table('currency_translations')->truncate();
        \DB::table('casino_currency')->truncate();
        Currency::truncate();

        // Enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $currencies = [
            [
                'iso3' => 'USD',
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'US Dollar',
                    ],
                    'ru' => [
                        'name' => 'Доллар США',
                    ],
                    'tr' => [
                        'name' => 'ABD Doları',
                    ],
                ],
            ],
            [
                'iso3' => 'EUR',
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Euro',
                    ],
                    'ru' => [
                        'name' => 'Евро',
                    ],
                    'tr' => [
                        'name' => 'Euro',
                    ],
                ],
            ],
            [
                'iso3' => 'BTC',
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Bitcoin',
                    ],
                    'ru' => [
                        'name' => 'Биткойн',
                    ],
                    'tr' => [
                        'name' => 'Bitcoin',
                    ],
                ],
            ],
            [
                'iso3' => 'LTC',
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Litecoin',
                    ],
                    'ru' => [
                        'name' => 'Лайткоин',
                    ],
                    'tr' => [
                        'name' => 'Litecoin',
                    ],
                ],
            ],
            [
                'iso3' => 'AUD',
                'sort_order' => 5,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Australian Dollar',
                    ],
                    'ru' => [
                        'name' => 'Австралийский доллар',
                    ],
                    'tr' => [
                        'name' => 'Avustralya Doları',
                    ],
                ],
            ],
            [
                'iso3' => 'AZN',
                'sort_order' => 6,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Azerbaijani Manat',
                    ],
                    'ru' => [
                        'name' => 'Азербайджанский манат',
                    ],
                    'tr' => [
                        'name' => 'Azerbaycan Manatı',
                    ],
                ],
            ],
            [
                'iso3' => 'ARS',
                'sort_order' => 7,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Argentine Peso',
                    ],
                    'ru' => [
                        'name' => 'Аргентинское песо',
                    ],
                    'tr' => [
                        'name' => 'Arjantin Pesosu',
                    ],
                ],
            ],
            [
                'iso3' => 'AMD',
                'sort_order' => 8,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Armenian Dram',
                    ],
                    'ru' => [
                        'name' => 'Армянский драм',
                    ],
                    'tr' => [
                        'name' => 'Ermeni Dramı',
                    ],
                ],
            ],
        ];

        foreach ($currencies as $currencyData) {
            $currency = Currency::create([
                'iso3' => $currencyData['iso3'],
                'sort_order' => $currencyData['sort_order'],
                'active' => $currencyData['active'],
            ]);

            foreach ($currencyData['translations'] as $locale => $translationData) {
                CurrencyTranslation::create([
                    'currency_id' => $currency->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                ]);
            }
        }
    }
}
