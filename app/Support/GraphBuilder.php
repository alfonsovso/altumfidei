<?php

namespace App\Support;

use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use App\Models\Stage;
use App\Models\Topic;
use Illuminate\Support\Collection;

/**
 * Builds the {nodes, links} structure consumed by the public knowledge graph.
 *
 * Node ids are prefixed by kind: "s:1" (stage), "t:4" (topic), "n:9" (knowledge node).
 */
class GraphBuilder
{
    /**
     * @return array{nodes: array<int, array<string, mixed>>, links: array<int, array<string, mixed>>}
     */
    public function full(): array
    {
        $stages = Stage::query()->published()->ordered()->with(['topics' => fn ($q) => $q->published()->with('nodes:id')])->get();
        $topics = $stages->flatMap->topics;
        $nodes = KnowledgeNode::query()->get();
        $connections = NodeConnection::query()->get();

        return $this->assemble($stages, $topics, $nodes, $connections);
    }

    /**
     * The neighbourhood of a topic: the topic, its nodes and the nodes connected to them.
     *
     * @return array{nodes: array<int, array<string, mixed>>, links: array<int, array<string, mixed>>}
     */
    public function forTopic(Topic $topic): array
    {
        $topic->loadMissing('nodes:id');
        $direct = $topic->nodes->pluck('id');

        $connections = NodeConnection::query()
            ->whereIn('source_id', $direct)
            ->orWhereIn('target_id', $direct)
            ->get();

        $ids = $direct->merge($connections->pluck('source_id'))->merge($connections->pluck('target_id'))->unique();
        $nodes = KnowledgeNode::query()->whereKey($ids)->get();

        return $this->assemble(collect(), collect([$topic]), $nodes, $connections);
    }

    /**
     * @param  Collection<int, Stage>  $stages
     * @param  Collection<int, Topic>  $topics
     * @param  Collection<int, KnowledgeNode>  $nodes
     * @param  Collection<int, NodeConnection>  $connections
     * @return array{nodes: array<int, array<string, mixed>>, links: array<int, array<string, mixed>>}
     */
    private function assemble(Collection $stages, Collection $topics, Collection $nodes, Collection $connections): array
    {
        $graphNodes = [];
        $links = [];

        foreach ($stages as $stage) {
            $graphNodes[] = [
                'id' => 's:'.$stage->id,
                'label' => $stage->translate('title'),
                'kind' => 'stage',
                'type' => __('site.graph.stage'),
                'color' => '#B08D3C',
                'url' => route('stages.show', $stage),
                'size' => 14,
            ];
        }

        $stageIds = $stages->pluck('id')->all();

        foreach ($topics as $topic) {
            $graphNodes[] = [
                'id' => 't:'.$topic->id,
                'label' => $topic->translate('title'),
                'kind' => 'topic',
                'type' => __('site.graph.topic'),
                'color' => '#4F6A9A',
                'url' => route('topics.show', $topic),
                'size' => 9,
            ];

            if (in_array($topic->stage_id, $stageIds, true)) {
                $links[] = ['source' => 's:'.$topic->stage_id, 'target' => 't:'.$topic->id, 'label' => null];
            }
        }

        $nodeIds = $nodes->pluck('id')->flip();

        foreach ($nodes as $node) {
            $graphNodes[] = [
                'id' => 'n:'.$node->id,
                'label' => $node->label(),
                'kind' => 'node',
                'type' => $node->type->getLabel(),
                'reference' => $node->reference,
                'color' => $node->type->hex(),
                'url' => route('nodes.show', $node),
                'size' => 6,
            ];
        }

        foreach ($topics as $topic) {
            foreach ($topic->nodes as $node) {
                if ($nodeIds->has($node->id)) {
                    $links[] = ['source' => 't:'.$topic->id, 'target' => 'n:'.$node->id, 'label' => null];
                }
            }
        }

        foreach ($connections as $connection) {
            if ($nodeIds->has($connection->source_id) && $nodeIds->has($connection->target_id)) {
                $links[] = [
                    'source' => 'n:'.$connection->source_id,
                    'target' => 'n:'.$connection->target_id,
                    'label' => $connection->translate('relation'),
                ];
            }
        }

        return ['nodes' => $graphNodes, 'links' => $links];
    }
}
