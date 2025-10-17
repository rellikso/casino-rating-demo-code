<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FrequentlyAskedQuestion>
 */
class FrequentlyAskedQuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sort_order' => $this->faker->numberBetween(0, 100),
            'active' => $this->faker->boolean,
        ];
    }
}
