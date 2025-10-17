<?php

namespace Database\Seeders;

use App\Models\BannerPosition;
use Illuminate\Database\Seeder;

class BannerPositionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            [
                'slug' => 'header',
                'translations' => [
                    'en' => 'Header',
                    'ru' => 'Шапка',
                    'tr' => 'Başlık',
                ],
            ],
            [
                'slug' => 'footer',
                'translations' => [
                    'en' => 'Footer',
                    'ru' => 'Подвал',
                    'tr' => 'Alt Bilgi',
                ],
            ],
            [
                'slug' => 'sidebar',
                'translations' => [
                    'en' => 'Sidebar',
                    'ru' => 'Боковая панель',
                    'tr' => 'Yan Menü',
                ],
            ],
        ];

        foreach ($positions as $positionData) {
            $position = BannerPosition::create([
                'slug' => $positionData['slug'],
            ]);

            foreach ($positionData['translations'] as $locale => $name) {
                $position->translations()->create([
                    'locale' => $locale,
                    'name' => $name,
                ]);
            }
        }
    }
}
