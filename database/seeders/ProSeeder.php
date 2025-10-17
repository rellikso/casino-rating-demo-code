<?php

namespace Database\Seeders;

use App\Models\Pro;
use App\Models\ProTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clear existing pros and related data
        ProTranslation::truncate();
        DB::table('casino_pro')->truncate();
        Pro::truncate();

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $pros = [
            [
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Fast Payout',
                    ],
                    'ru' => [
                        'name' => 'Быстрая выплата',
                    ],
                    'tr' => [
                        'name' => 'Hızlı Ödeme',
                    ],
                ],
            ],
            [
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Live Chat Support',
                    ],
                    'ru' => [
                        'name' => 'Поддержка через чат',
                    ],
                    'tr' => [
                        'name' => 'Canlı Sohbet Desteği',
                    ],
                ],
            ],
            [
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Mobile Friendly',
                    ],
                    'ru' => [
                        'name' => 'Мобильная версия',
                    ],
                    'tr' => [
                        'name' => 'Mobil Uyumlu',
                    ],
                ],
            ],
            [
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Wide Game Selection',
                    ],
                    'ru' => [
                        'name' => 'Широкий выбор игр',
                    ],
                    'tr' => [
                        'name' => 'Geniş Oyun Seçimi',
                    ],
                ],
            ],
        ];

        foreach ($pros as $proData) {
            $pro = Pro::create([
                'sort_order' => $proData['sort_order'],
                'active' => $proData['active'],
            ]);

            foreach ($proData['translations'] as $locale => $translationData) {
                ProTranslation::create([
                    'pro_id' => $pro->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                ]);
            }
        }
    }
}
