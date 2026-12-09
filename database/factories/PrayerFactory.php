<?php

namespace Database\Factories;

use App\Enums\PrayerCategory;
use App\Models\Prayer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Prayer>
 */
class PrayerFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(3), '.');

        return [
            'slug' => Str::slug($title),
            'category' => PrayerCategory::Daily,
            'title' => ['es' => Str::ucfirst($title), 'en' => Str::ucfirst($title)],
            'text' => ['es' => fake()->paragraph(), 'en' => fake()->paragraph()],
            'latin_text' => null,
            'position' => fake()->numberBetween(1, 50),
            'is_published' => true,
        ];
    }
}
