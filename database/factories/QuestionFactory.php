<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    public function definition(): array
    {
        $question = rtrim(fake()->unique()->sentence(6), '.').'?';

        return [
            'slug' => Str::slug($question),
            'question' => ['es' => '¿'.$question, 'en' => $question],
            'answer' => ['es' => '<p>'.fake()->paragraph().'</p>', 'en' => '<p>'.fake()->paragraph().'</p>'],
            'catechism_refs' => [1700],
            'position' => fake()->numberBetween(1, 50),
            'is_published' => true,
        ];
    }
}
