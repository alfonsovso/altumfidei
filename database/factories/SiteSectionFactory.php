<?php

namespace Database\Factories;

use App\Models\SiteSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteSection>
 */
class SiteSectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'key' => 'home.'.fake()->unique()->slug(2),
            'page' => 'home',
            'title' => ['es' => fake()->sentence(3), 'en' => fake()->sentence(3)],
            'body' => ['es' => fake()->paragraph(), 'en' => fake()->paragraph()],
            'position' => 1,
            'is_active' => true,
        ];
    }
}
