<?php

namespace Database\Factories;

use App\Models\Stage;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Topic>
 */
class TopicFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'stage_id' => Stage::factory(),
            'slug' => Str::slug($title),
            'title' => ['es' => $title, 'en' => $title.' (EN)'],
            'summary' => ['es' => fake()->sentence(), 'en' => fake()->sentence()],
            'content' => ['es' => '<p>'.fake()->paragraph().'</p>', 'en' => '<p>'.fake()->paragraph().'</p>'],
            'position' => fake()->numberBetween(1, 50),
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
