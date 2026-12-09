<?php

namespace Database\Factories;

use App\Models\GlossaryTerm;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GlossaryTerm>
 */
class GlossaryTermFactory extends Factory
{
    public function definition(): array
    {
        $term = Str::ucfirst(fake()->unique()->word());

        return [
            'slug' => Str::slug($term),
            'term' => ['es' => $term, 'en' => $term],
            'definition' => ['es' => fake()->sentence(12), 'en' => fake()->sentence(12)],
            'catechism_refs' => [1996],
        ];
    }
}
