<?php

namespace App\Http\Controllers;

use App\Enums\NodeType;
use App\Support\GraphBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class GraphController extends Controller
{
    public function index(): View
    {
        return view('site.graph', [
            'types' => NodeType::cases(),
        ]);
    }

    public function data(GraphBuilder $graph): JsonResponse
    {
        return response()->json($graph->full());
    }
}
