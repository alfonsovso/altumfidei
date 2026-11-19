<?php

namespace Database\Factories;

use App\Enums\NodeType;
use App\Models\KnowledgeNode;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<KnowledgeNode>
 */
class KnowledgeNodeFactory extends Factory
{
    public function definition(): array
    {
        $title = rtrim(fake()->unique()->sentence(3), '.');

        return [
            'type' => fake()->randomElement(NodeType::cases()),
            'slug' => Str::slug($title),
            'title' => ['es' => $title, 'en' => $title.' (EN)'],
            'description' => ['es' => fake()->sentence(), 'en' => fake()->sentence()],
            'reference' => 'Jn '.fake()->numberBetween(1, 21).','.fake()->numberBetween(1, 40),
        ];
    }
}
