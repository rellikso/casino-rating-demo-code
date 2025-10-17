<?php

namespace Database\Factories;

use App\Models\BonusBadge;
use App\Models\BonusBadgeTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BonusBadgeTranslation>
 */
class BonusBadgeTranslationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BonusBadgeTranslation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bonus_badge_id' => BonusBadge::factory(),
            'locale' => $this->faker->randomElement(['en', 'ru', 'tr']),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->optional()->paragraph(),
        ];
    }
}
