<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'sort_order' => 1,
                'is_active' => true,
                'translations' => [
                    ['locale' => 'en', 'name' => 'Popular Casinos', 'slug' => 'popular-casinos'],
                    ['locale' => 'tr', 'name' => 'Popüler Casino Siteleri', 'slug' => 'populer-casino-siteleri'],
                    ['locale' => 'ru', 'name' => 'Популярные казино', 'slug' => 'populyarnye-kazino'],
                ],
            ],
            [
                'sort_order' => 2,
                'is_active' => true,
                'translations' => [
                    ['locale' => 'en', 'name' => 'New Casinos', 'slug' => 'new-casinos'],
                    ['locale' => 'tr', 'name' => 'Yeni Casino Siteleri', 'slug' => 'yeni-casino-siteleri'],
                    ['locale' => 'ru', 'name' => 'Новые казино', 'slug' => 'novye-kazino'],
                ],
            ],
            [
                'sort_order' => 3,
                'is_active' => true,
                'translations' => [
                    ['locale' => 'en', 'name' => 'Best Bonuses', 'slug' => 'best-bonuses'],
                    ['locale' => 'tr', 'name' => 'En İyi Bonuslar', 'slug' => 'en-iyi-bonuslar'],
                    ['locale' => 'ru', 'name' => 'Лучшие бонусы', 'slug' => 'luchshie-bonusy'],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create([
                'sort_order' => $categoryData['sort_order'],
                'is_active' => $categoryData['is_active'],
            ]);

            foreach ($categoryData['translations'] as $translation) {
                $category->translations()->create($translation);
            }
        }
    }
}
