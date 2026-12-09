<?php

namespace Database\Factories;

use App\Models\ConscienceQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ConscienceQuestion>
 */
class ConscienceQuestionFactory extends Factory
{
    public function definition(): array
    {
        $question = rtrim(fake()->sentence(8), '.').'?';

        return [
            'commandment' => fake()->numberBetween(1, 10),
            'question' => ['es' => '¿'.$question, 'en' => $question],
            'position' => fake()->numberBetween(1, 20),
        ];
    }
}
