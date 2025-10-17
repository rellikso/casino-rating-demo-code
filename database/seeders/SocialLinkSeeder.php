<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $socialLinks = [
            [
                'logo' => 'facebook.png',
                'title' => 'Facebook',
                'url' => 'https://facebook.com/example',
                'sort_order' => 1,
                'active' => true,
            ],
            [
                'logo' => 'x.png',
                'title' => 'X',
                'url' => 'https://x.com/example',
                'sort_order' => 2,
                'active' => true,
            ],
            [
                'logo' => 'instagram.png',
                'title' => 'Instagram',
                'url' => 'https://instagram.com/example',
                'sort_order' => 3,
                'active' => true,
            ],
            [
                'logo' => 'youtube.png',
                'title' => 'YouTube',
                'url' => 'https://youtube.com/example',
                'sort_order' => 4,
                'active' => true,
            ],
            [
                'logo' => 'telegram.png',
                'title' => 'Telegram',
                'url' => 'https://t.me/example',
                'sort_order' => 5,
                'active' => true,
            ],
        ];

        foreach ($socialLinks as $socialLink) {
            SocialLink::updateOrCreate(
                ['title' => $socialLink['title']],
                $socialLink
            );
        }
    }
}
