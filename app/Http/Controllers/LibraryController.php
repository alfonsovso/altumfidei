<?php

namespace App\Http\Controllers;

use App\Enums\ResourceKind;
use App\Models\ConscienceQuestion;
use App\Models\GlossaryTerm;
use App\Models\LearningResource;
use App\Models\Prayer;
use App\Models\Question;
use App\Support\LiturgicalCalendar;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * The study library: questions, glossary, prayers, resources and the examination of conscience.
 */
class LibraryController extends Controller
{
    public function index(): View
    {
        return view('site.library.index', [
            'day' => LiturgicalCalendar::day(Carbon::today()),
            'counts' => [
                'questions' => Question::query()->published()->count(),
                'glossary' => GlossaryTerm::query()->count(),
                'prayers' => Prayer::query()->published()->count(),
                'resources' => LearningResource::query()->published()->count(),
            ],
        ]);
    }

    public function questions(): View
    {
        return view('site.library.questions', [
            'questions' => Question::query()->published()->ordered()->with(['topic' => fn ($q) => $q->published()])->get(),
        ]);
    }

    public function question(Question $question): View
    {
        abort_unless($question->is_published, 404);

        $question->load(['topic', 'asker']);

        return view('site.library.question', [
            'question' => $question,
        ]);
    }

    public function glossary(): View
    {
        $terms = GlossaryTerm::query()->get()
            ->sortBy(fn (GlossaryTerm $term): string => mb_strtolower(Str::ascii($term->label())))
            ->groupBy(fn (GlossaryTerm $term): string => $term->initial());

        return view('site.library.glossary', [
            'groups' => $terms,
        ]);
    }

    public function prayers(): View
    {
        return view('site.library.prayers', [
            'groups' => Prayer::query()->published()->ordered()->get()->groupBy(fn (Prayer $p): string => $p->category->value),
        ]);
    }

    public function prayer(Prayer $prayer): View
    {
        abort_unless($prayer->is_published, 404);

        return view('site.library.prayer', [
            'prayer' => $prayer,
        ]);
    }

    public function resources(): View
    {
        $resources = LearningResource::query()->published()->ordered()->get();

        return view('site.library.resources', [
            'groups' => collect(ResourceKind::cases())
                ->mapWithKeys(fn (ResourceKind $kind): array => [$kind->value => $resources->where('kind', $kind)->values()])
                ->filter(fn ($items) => $items->isNotEmpty()),
        ]);
    }

    public function examination(): View
    {
        return view('site.library.examination', [
            'commandments' => ConscienceQuestion::query()->ordered()->get()->groupBy('commandment'),
        ]);
    }
}
