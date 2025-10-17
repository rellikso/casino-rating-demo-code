<?php

namespace Database\Factories;

use App\Models\Casino;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bonus>
 */
class BonusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'promocode' => $this->faker->unique()->regexify('[A-Z0-9]{8}'),
            'casino_id' => Casino::factory(),
            'max_amount' => $this->faker->randomFloat(2, 100, 5000),
            'wagering' => $this->faker->randomFloat(2, 1, 50),
            'freespins' => $this->faker->numberBetween(0, 100),
            'in_stories_presence' => $this->faker->boolean,
            'story_image' => $this->faker->imageUrl(640, 480, 'nightlife'),
            'likes_count' => $this->faker->numberBetween(0, 1000),
            'expires_at' => $this->faker->optional()->dateTimeBetween('+1 week', '+1 year'),
        ];
    }
}
