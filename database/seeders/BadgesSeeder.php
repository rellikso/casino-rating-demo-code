<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\BadgeTranslation;
use Illuminate\Database\Seeder;

class BadgesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $badges = [
            [
                'active' => true,
                'translations' => [
                    'en' => [
                        'title' => 'Top Casino',
                    ],
                    'ru' => [
                        'title' => 'Топ казино',
                    ],
                    'tr' => [
                        'title' => 'En İyi Casino',
                    ],
                ],
            ],
            [
                'active' => true,
                'translations' => [
                    'en' => [
                        'title' => 'Best Payout',
                    ],
                    'ru' => [
                        'title' => 'Лучшие выплаты',
                    ],
                    'tr' => [
                        'title' => 'En İyi Ödeme',
                    ],
                ],
            ],
            [
                'active' => true,
                'translations' => [
                    'en' => [
                        'title' => 'Secure & Licensed',
                    ],
                    'ru' => [
                        'title' => 'Безопасно и лицензировано',
                    ],
                    'tr' => [
                        'title' => 'Güvenli ve Lisanslı',
                    ],
                ],
            ],
        ];

        foreach ($badges as $badgeData) {
            $badge = Badge::create([
                'active' => $badgeData['active'],
            ]);

            foreach ($badgeData['translations'] as $locale => $translationData) {
                BadgeTranslation::create([
                    'badge_id' => $badge->id,
                    'locale' => $locale,
                    'title' => $translationData['title'],
                ]);
            }
        }
    }
}
