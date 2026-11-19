<?php

namespace Database\Factories;

use App\Models\Saint;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Saint>
 */
class SaintFactory extends Factory
{
    public function definition(): array
    {
        $name = 'San '.fake()->unique()->firstName();

        return [
            'slug' => Str::slug($name),
            'name' => ['es' => $name, 'en' => str_replace('San ', 'Saint ', $name)],
            'epithet' => ['es' => 'Confesor', 'en' => 'Confessor'],
            'biography' => ['es' => '<p>'.fake()->paragraph().'</p>', 'en' => '<p>'.fake()->paragraph().'</p>'],
            'feast_day' => '1 de enero',
            'position' => fake()->numberBetween(1, 50),
            'is_published' => true,
        ];
    }
}
