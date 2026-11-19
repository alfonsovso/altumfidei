<?php

namespace App\Http\Controllers;

use App\Models\Saint;
use App\Support\ReadingProgress;
use Illuminate\Contracts\View\View;

class SaintController extends Controller
{
    public function index(ReadingProgress $progress): View
    {
        $saints = Saint::query()->published()->ordered()->with(['topics' => fn ($q) => $q->published()])->get();
        $read = $progress->readTopicIds();
        $all = $progress->unlocksEverything();

        $cards = $saints->map(fn (Saint $saint): array => [
            'saint' => $saint,
            'unlocked' => $all || $saint->isUnlockedFor($read),
        ]);

        return view('site.saints.index', [
            'cards' => $cards,
            'unlockedCount' => $cards->where('unlocked', true)->count(),
        ]);
    }

    public function show(Saint $saint, ReadingProgress $progress): View
    {
        abort_unless($saint->is_published, 404);

        $saint->load(['topics' => fn ($q) => $q->published()->with('stage')]);

        return view('site.saints.show', [
            'saint' => $saint,
            'unlocked' => $progress->unlocksEverything() || $saint->isUnlockedFor($progress->readTopicIds()),
        ]);
    }
}
