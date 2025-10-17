<?php

namespace Database\Seeders;

use App\Models\BlacklistingReason;
use Illuminate\Database\Seeder;

class BlacklistingReasonsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locales = config('languages');

        $data = [
            [
                [
                    'title' => 'Самый низкий рейтинг пользователей',
                ],
                [
                    'title' => 'Lowest user rating',
                ],
                [
                    'title' => 'En düşük kullanıcı puanı',
                ],
            ],
            [
                [
                    'title' => 'Нет действующей лицензии',
                ],
                [
                    'title' => 'No valid license',
                ],
                [
                    'title' => 'Geçerli lisans yok',
                ],
            ],
            [
                [
                    'title' => 'Агрессивный маркетинг',
                ],
                [
                    'title' => 'Aggressive marketing',
                ],
                [
                    'title' => 'Agresif pazarlama',
                ],
            ],
        ];

        foreach ($data as $blacklistingReasonItem) {
            $blacklistingReason = BlacklistingReason::create();

            foreach ($blacklistingReasonItem as $key => $item) {
                $blacklistingReason->translations()->create([
                    'locale' => $locales[$key],
                    'title' => $item['title'],
                ]);
            }
        }
    }
}
