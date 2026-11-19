<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeNode;
use App\Models\Stage;
use App\Models\Topic;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'stages' => Stage::query()->published()->ordered()->withCount(['topics' => fn ($q) => $q->published()])->get(),
            'stats' => [
                'stages' => Stage::query()->published()->count(),
                'topics' => Topic::query()->published()->count(),
                'nodes' => KnowledgeNode::query()->count(),
            ],
        ]);
    }
}
