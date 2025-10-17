<?php

namespace Database\Seeders;

use App\Models\Contra;
use App\Models\ContraTranslation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clear existing contras and related data
        ContraTranslation::truncate();
        DB::table('casino_contra')->truncate();
        Contra::truncate();

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $contras = [
            [
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Slow Payout',
                    ],
                    'ru' => [
                        'name' => 'Медленная выплата',
                    ],
                    'tr' => [
                        'name' => 'Yavaş Ödeme',
                    ],
                ],
            ],
            [
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'High Rollover Requirements',
                    ],
                    'ru' => [
                        'name' => 'Высокие требования по отыгрышу',
                    ],
                    'tr' => [
                        'name' => 'Yüksek Devir Gereksinimleri',
                    ],
                ],
            ],
            [
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Limited Payment Methods',
                    ],
                    'ru' => [
                        'name' => 'Ограниченные способы оплаты',
                    ],
                    'tr' => [
                        'name' => 'Sınırlı Ödeme Yöntemleri',
                    ],
                ],
            ],
            [
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'No Mobile App',
                    ],
                    'ru' => [
                        'name' => 'Нет мобильного приложения',
                    ],
                    'tr' => [
                        'name' => 'Mobil Uygulama Yok',
                    ],
                ],
            ],
        ];

        foreach ($contras as $contraData) {
            $contra = Contra::create([
                'sort_order' => $contraData['sort_order'],
                'active' => $contraData['active'],
            ]);

            foreach ($contraData['translations'] as $locale => $translationData) {
                ContraTranslation::create([
                    'contra_id' => $contra->id,
                    'locale' => $locale,
                    'name' => $translationData['name'],
                ]);
            }
        }
    }
}
