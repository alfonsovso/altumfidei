<?php

namespace Database\Factories;

use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NodeConnection>
 */
class NodeConnectionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'source_id' => KnowledgeNode::factory(),
            'target_id' => KnowledgeNode::factory(),
            'relation' => ['es' => 'explica', 'en' => 'explains'],
        ];
    }
}
