<?php

namespace Database\Factories;

use App\Models\FrequentlyAskedQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FrequentlyAskedQuestionTranslation>
 */
class FrequentlyAskedQuestionTranslationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'frequently_asked_question_id' => FrequentlyAskedQuestion::factory(),
            'locale' => $this->faker->randomElement(['en', 'ru', 'tr']),
            'question' => $this->faker->sentence,
            'answer' => $this->faker->paragraph,
        ];
    }
}
