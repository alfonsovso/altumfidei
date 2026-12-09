<?php

namespace Database\Factories;

use App\Models\Reflection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Reflection>
 */
class ReflectionFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'slug' => Str::slug($title),
            'title' => ['es' => $title, 'en' => $title.' (EN)'],
            'excerpt' => ['es' => fake()->sentence(), 'en' => fake()->sentence()],
            'body' => ['es' => '<p>'.fake()->paragraph().'</p>', 'en' => '<p>'.fake()->paragraph().'</p>'],
            'catechism_refs' => [27],
            'scripture_refs' => 'Sal 42,2',
            'is_published' => true,
        ];
    }

    public function private(): static
    {
        return $this->state(['is_published' => false, 'published_at' => null]);
    }
}
