<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Casino>
 */
class CasinoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company;

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(1, 1000),
            'url' => $this->faker->url,
            'logo' => $this->faker->imageUrl(200, 200, 'business'),
            'photo' => $this->faker->imageUrl(640, 480, 'business'),
            'is_blacklisted' => false,
            'min_deposit' => $this->faker->randomFloat(2, 10, 100),
            'wagering' => $this->faker->numberBetween(1, 50),
            'rating_editors' => $this->faker->randomFloat(2, 1, 5),
            'rating_speed' => $this->faker->randomFloat(2, 1, 5),
            'rating_reliability' => $this->faker->randomFloat(2, 1, 5),
            'payout_min' => $this->faker->randomFloat(2, 10, 100),
            'payout_max' => $this->faker->randomFloat(2, 1000, 10000),
            'min_withdrawal' => $this->faker->randomFloat(2, 10, 100),
            'max_withdrawal' => $this->faker->randomFloat(2, 1000, 10000),
            'win_rate' => $this->faker->numberBetween(90, 98),
            'games_number' => $this->faker->numberBetween(100, 10000).'+',
            'bount_bonuses' => $this->faker->boolean,
            'for_highrollers' => $this->faker->boolean,
            'mobile_version' => $this->faker->boolean,
            'affiliate_program' => $this->faker->boolean,
        ];
    }
}
