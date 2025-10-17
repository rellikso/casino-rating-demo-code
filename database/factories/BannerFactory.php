<?php

namespace Database\Factories;

use App\Models\BannerPosition;
use App\Models\Casino;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Banner>
 */
class BannerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'position_id' => BannerPosition::factory(),
            'casino_id' => Casino::factory(),
            'image' => $this->faker->imageUrl(),
            'expires_at' => $this->faker->optional()->dateTimeBetween('+1 month', '+1 year'),
        ];
    }
}
