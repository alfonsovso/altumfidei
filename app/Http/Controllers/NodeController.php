<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeNode;
use Illuminate\Contracts\View\View;

class NodeController extends Controller
{
    public function __invoke(KnowledgeNode $node): View
    {
        $node->load(['topics' => fn ($q) => $q->published()->with('stage')]);

        return view('site.nodes.show', [
            'node' => $node,
            'neighbours' => $node->neighbours(),
        ]);
    }
}
