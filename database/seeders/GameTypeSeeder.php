<?php

namespace Database\Seeders;

use App\Models\GameType;
use App\Models\GameTypeTranslation;
use Illuminate\Database\Seeder;

class GameTypeSeeder extends Seeder
{
    /**
     * Generate a system name from English text
     */
    private function generateSystemName(string $text): string
    {
        // Convert to lowercase
        $text = strtolower($text);
        // Replace spaces and special characters with hyphens
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        // Remove leading and trailing hyphens
        $text = trim($text, '-');

        return $text;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gameTypes = [
            [
                'sort_order' => 1,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Slots',
                    ],
                    'ru' => [
                        'name' => 'Слоты',
                    ],
                    'tr' => [
                        'name' => 'Slotlar',
                    ],
                ],
            ],
            [
                'sort_order' => 2,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Roulette',
                    ],
                    'ru' => [
                        'name' => 'Рулетка',
                    ],
                    'tr' => [
                        'name' => 'Rulet',
                    ],
                ],
            ],
            [
                'sort_order' => 3,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Poker',
                    ],
                    'ru' => [
                        'name' => 'Покер',
                    ],
                    'tr' => [
                        'name' => 'Poker',
                    ],
                ],
            ],
            [
                'sort_order' => 4,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Sports betting',
                    ],
                    'ru' => [
                        'name' => 'Ставки на спорт',
                    ],
                    'tr' => [
                        'name' => 'Spor Bahisleri',
                    ],
                ],
            ],
            [
                'sort_order' => 5,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Baccarat',
                    ],
                    'ru' => [
                        'name' => 'Баккара',
                    ],
                    'tr' => [
                        'name' => 'Baccarat',
                    ],
                ],
            ],
            [
                'sort_order' => 6,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Bingo',
                    ],
                    'ru' => [
                        'name' => 'Бинго',
                    ],
                    'tr' => [
                        'name' => 'Bingo',
                    ],
                ],
            ],
            [
                'sort_order' => 7,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'Blackjack',
                    ],
                    'ru' => [
                        'name' => 'Блэкджек',
                    ],
                    'tr' => [
                        'name' => 'Blackjack',
                    ],
                ],
            ],
            [
                'sort_order' => 8,
                'active' => true,
                'translations' => [
                    'en' => [
                        'name' => 'VideoPoker',
                    ],
                    'ru' => [
                        'name' => 'Видео покер',
                    ],
                    'tr' => [
                        'name' => 'Video Poker',
                    ],
                ],
            ],
        ];

        foreach ($gameTypes as $gameTypeData) {
            // Get the English name to generate system name
            $englishName = $gameTypeData['translations']['en']['name'] ?? '';
            $systemName = $englishName ? $this->generateSystemName($englishName) : null;

            // Try to find existing record by system name
            $gameType = $systemName ? GameType::where('system_name', $systemName)->first() : null;

            // If not found, try to find the record by matching English translation
            if ($gameType) {
                // Update existing record
                $gameType->update([
                    'system_name' => $systemName,
                    'sort_order' => $gameTypeData['sort_order'],
                    'active' => $gameTypeData['active'],
                ]);
            } else {
                // If no existing record by system name, try to find the record by matching English translation
                $gameType = $englishName ? GameType::whereHas('translations', function ($query) use ($gameTypeData) {
                    $query->where('locale', 'en')->where('name', $gameTypeData['translations']['en']['name']);
                })->first() : null;

                if ($gameType) {
                    // Update existing record
                    $gameType->update([
                        'system_name' => $systemName,
                        'sort_order' => $gameTypeData['sort_order'],
                        'active' => $gameTypeData['active'],
                    ]);
                } else {
                    // Create new record
                    $gameType = GameType::create([
                        'system_name' => $systemName,
                        'sort_order' => $gameTypeData['sort_order'],
                        'active' => $gameTypeData['active'],
                    ]);
                }
            }

            // Handle translations
            foreach ($gameTypeData['translations'] as $locale => $translationData) {
                // Check if translation already exists
                $existingTranslation = $gameType->translations()->where('locale', $locale)->first();

                if ($existingTranslation) {
                    // Update existing translation
                    $existingTranslation->update([
                        'name' => $translationData['name'],
                    ]);
                } else {
                    // Create new translation
                    GameTypeTranslation::create([
                        'game_type_id' => $gameType->id,
                        'locale' => $locale,
                        'name' => $translationData['name'],
                    ]);
                }
            }
        }
    }
}
