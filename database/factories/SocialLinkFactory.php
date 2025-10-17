<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SocialLink>
 */
class SocialLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'logo' => $this->faker->word.'.png',
            'title' => $this->faker->sentence(3),
            'url' => $this->faker->url,
            'sort_order' => $this->faker->numberBetween(1, 100),
            'active' => $this->faker->boolean(80), // 80% chance of being active
        ];
    }
}
