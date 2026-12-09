<?php

namespace Database\Factories;

use App\Enums\ResourceKind;
use App\Models\LearningResource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LearningResource>
 */
class LearningResourceFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'kind' => ResourceKind::Book,
            'title' => ['es' => $title, 'en' => $title],
            'author' => fake()->name(),
            'url' => fake()->url(),
            'description' => ['es' => fake()->sentence(), 'en' => fake()->sentence()],
            'position' => fake()->numberBetween(1, 50),
            'is_published' => true,
        ];
    }
}
