<?php

namespace Database\Seeders;

use App\Models\DiagramPart;
use Illuminate\Database\Seeder;

class DiagramPartsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = config('languages');

        $data = [
            // Security & fairness - 20% - #228734
            [
                'color' => '#228734',
                'percent' => 20,
                'sort_order' => 10,
                'translations' => [
                    [
                        'title' => 'Безопасность и честность',
                    ],
                    [
                        'title' => 'Security & fairness',
                    ],
                    [
                        'title' => 'Güvenlik ve dürüstlük',
                    ],
                ],
            ],
            // Bonuses & promotions - 15% - #14B8A6
            [
                'color' => '#14B8A6',
                'percent' => 15,
                'sort_order' => 20,
                'translations' => [
                    [
                        'title' => 'Бонусы и промоакции',
                    ],
                    [
                        'title' => 'Bonuses & promotions',
                    ],
                    [
                        'title' => 'Bonuslar ve promosyonlar',
                    ],
                ],
            ],
            // Game selection & software - 15% - #3B82F6
            [
                'color' => '#3B82F6',
                'percent' => 15,
                'sort_order' => 30,
                'translations' => [
                    [
                        'title' => 'Выбор игр и программное обеспечение',
                    ],
                    [
                        'title' => 'Game selection & software',
                    ],
                    [
                        'title' => 'Oyun seçimi ve yazılım',
                    ],
                ],
            ],
            // Localization - 10% - #6366F1
            [
                'color' => '#6366F1',
                'percent' => 10,
                'sort_order' => 40,
                'translations' => [
                    [
                        'title' => 'Локализация',
                    ],
                    [
                        'title' => 'Localization',
                    ],
                    [
                        'title' => 'Yerelleştirme',
                    ],
                ],
            ],
            // Mobile friendliness - 10% - #EC4899
            [
                'color' => '#EC4899',
                'percent' => 10,
                'sort_order' => 50,
                'translations' => [
                    [
                        'title' => 'Мобильная дружелюбность',
                    ],
                    [
                        'title' => 'Mobile friendliness',
                    ],
                    [
                        'title' => 'Mobil uyumluluk',
                    ],
                ],
            ],
            // Banking options & payout speed - 15% - #F59E0B
            [
                'color' => '#F59E0B',
                'percent' => 15,
                'sort_order' => 60,
                'translations' => [
                    [
                        'title' => 'Банковские опции и скорость выплат',
                    ],
                    [
                        'title' => 'Banking options & payout speed',
                    ],
                    [
                        'title' => 'Bankacılık seçenekleri ve ödeme hızı',
                    ],
                ],
            ],
            // Customer care - 15% - #FACC15
            [
                'color' => '#FACC15',
                'percent' => 15,
                'sort_order' => 70,
                'translations' => [
                    [
                        'title' => 'Забота о клиентах',
                    ],
                    [
                        'title' => 'Customer care',
                    ],
                    [
                        'title' => 'Müşteri hizmetleri',
                    ],
                ],
            ],
        ];

        // Clear existing diagram parts
        DiagramPart::query()->delete();

        // Create new diagram parts
        foreach ($data as $partData) {
            $diagramPart = DiagramPart::create([
                'color' => $partData['color'],
                'percent' => $partData['percent'],
                'active' => true,
                'sort_order' => $partData['sort_order'],
            ]);

            // Create translations
            foreach ($partData['translations'] as $key => $translation) {
                $diagramPart->translations()->create([
                    'locale' => $locales[$key],
                    'title' => $translation['title'],
                ]);
            }
        }
    }
}
