<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeNode;
use App\Models\Reflection;
use App\Models\Saint;
use App\Models\Stage;
use App\Models\Topic;
use App\Models\User;
use App\Support\LiturgicalCalendar;
use App\Support\ReadingProgress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function __invoke(Request $request, ReadingProgress $progress): View
    {
        $today = Carbon::today();
        $user = $request->user() instanceof User ? $request->user() : null;
        $read = $progress->readTopicIds();
        $all = $progress->unlocksEverything();

        // Saint of the day, or else the next feast in the gallery.
        $feastSaints = Saint::query()->published()->whereNotNull('feast_month')->with('topics')->get()
            ->map(fn (Saint $saint): array => ['saint' => $saint, 'date' => $saint->nextFeast($today), 'unlocked' => $all || $saint->isUnlockedFor($read)])
            ->filter(fn (array $item): bool => $item['date'] !== null)
            ->sortBy(fn (array $item) => $item['date']);

        return view('site.home', [
            'stages' => Stage::query()->published()->ordered()->withCount(['topics' => fn ($q) => $q->published()])->get(),
            'stats' => [
                'stages' => Stage::query()->published()->count(),
                'topics' => Topic::query()->published()->count(),
                'nodes' => KnowledgeNode::query()->count(),
            ],
            'today' => $today,
            'season' => LiturgicalCalendar::seasonOn($today),
            'day' => LiturgicalCalendar::day($today),
            'nextCelebration' => LiturgicalCalendar::upcoming($today, 1)[0] ?? null,
            'feast' => $feastSaints->first(),
            'reflections' => Reflection::query()->visibleTo($user)->latestFirst()->limit(3)->get(),
        ]);
    }
}
