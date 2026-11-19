<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;

class StageController extends Controller
{
    public function index(): View
    {
        return view('site.stages.index', [
            'stages' => $this->publishedStages(),
        ]);
    }

    public function show(Stage $stage): View
    {
        abort_unless($stage->is_published, 404);

        $stage->load(['topics' => fn ($q) => $q->published()->withCount('nodes')]);

        $stages = Stage::query()->published()->ordered()->get(['id', 'slug', 'title', 'position']);
        $index = (int) $stages->search(fn (Stage $s): bool => $s->is($stage));

        return view('site.stages.show', [
            'stage' => $stage,
            'number' => $index + 1,
            'previous' => $index > 0 ? $stages[$index - 1] : null,
            'next' => $stages[$index + 1] ?? null,
        ]);
    }

    /**
     * Customer dashboard (Livewire starter kit area).
     */
    public function dashboard(): View
    {
        return view('dashboard', [
            'stages' => $this->publishedStages(),
        ]);
    }

    /**
     * @return Collection<int, Stage>
     */
    private function publishedStages()
    {
        return Stage::query()
            ->published()
            ->ordered()
            ->with(['topics' => fn ($q) => $q->published()])
            ->get();
    }
}
