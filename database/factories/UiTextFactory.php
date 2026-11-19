<?php

namespace Database\Factories;

use App\Models\UiText;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UiText>
 */
class UiTextFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => 'custom.'.fake()->unique()->slug(2),
            'group' => 'custom',
            'value' => ['es' => fake()->words(2, true), 'en' => fake()->words(2, true)],
        ];
    }
}
