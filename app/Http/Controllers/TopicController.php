<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Support\GraphBuilder;
use App\Support\ReadingProgress;
use Illuminate\Contracts\View\View;

class TopicController extends Controller
{
    public function __invoke(Topic $topic, GraphBuilder $graph, ReadingProgress $progress): View
    {
        $topic->load(['stage', 'nodes', 'saints' => fn ($q) => $q->published()]);

        abort_unless($topic->is_published && $topic->stage?->is_published, 404);

        // Reading a topic unlocks its saints in the gallery.
        $progress->markRead($topic);

        $siblings = $topic->stage->topics()->published()->get(['id', 'slug', 'title', 'position', 'stage_id']);
        $index = $siblings->search(fn (Topic $t): bool => $t->is($topic));

        return view('site.topics.show', [
            'topic' => $topic,
            'nodesByType' => $topic->nodes->groupBy(fn ($node) => $node->type->getLabel()),
            'sources' => collect($topic->sources ?? [])->filter(fn (array $source): bool => filled($source['title'] ?? null))->values(),
            'graph' => $graph->forTopic($topic),
            'previous' => $index > 0 ? $siblings[$index - 1] : null,
            'next' => $siblings[$index + 1] ?? null,
        ]);
    }
}
