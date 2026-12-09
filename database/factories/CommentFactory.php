<?php

namespace Database\Factories;

use App\Enums\CommentKind;
use App\Models\Comment;
use App\Models\Reflection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'commentable_type' => Reflection::communityAlias(),
            'commentable_id' => Reflection::factory(),
            'user_id' => User::factory(),
            'kind' => CommentKind::Comment,
            'body' => fake()->paragraph(),
            'is_approved' => false,
        ];
    }

    public function approved(): static
    {
        return $this->state(['is_approved' => true]);
    }

    public function correction(?string $source = null): static
    {
        return $this->state(['kind' => CommentKind::Correction, 'source' => $source ?? 'CIC 27']);
    }
}
