<?php

namespace App\Http\Controllers;

use App\Enums\DoubtStatus;
use App\Enums\ReflectionType;
use App\Models\Reflection;
use App\Models\User;
use App\Support\CatechismParagraphs;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user() instanceof User ? $request->user() : null;
        $paragraph = $request->integer('cic');
        $type = ReflectionType::tryFrom((string) $request->query('tipo'));
        $status = $type === ReflectionType::Doubt ? DoubtStatus::tryFrom((string) $request->query('estado')) : null;

        $reflections = Reflection::query()
            ->visibleTo($user)
            ->when(CatechismParagraphs::isValid($paragraph), fn ($q) => $q->referencingParagraph($paragraph))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($status, fn ($q) => $q->where('doubt_status', $status))
            ->with(['topic', 'resolution'])
            ->latestFirst()
            ->paginate(10)
            ->withQueryString();

        return view('site.journal.index', [
            'reflections' => $reflections,
            'paragraph' => CatechismParagraphs::isValid($paragraph) ? $paragraph : null,
            'type' => $type,
            'status' => $status,
            'openDoubts' => Reflection::query()->visibleTo($user)->where('type', ReflectionType::Doubt)->where('doubt_status', DoubtStatus::Open)->count(),
        ]);
    }

    public function show(Request $request, Reflection $reflection): View
    {
        $user = $request->user() instanceof User ? $request->user() : null;

        abort_unless($reflection->isVisibleTo($user), 404);

        $reflection->load(['topic.stage', 'resolution', 'milestone']);

        $siblings = Reflection::query()->visibleTo($user)->latestFirst()->get(['id', 'slug', 'title', 'published_at', 'created_at']);
        $index = (int) $siblings->search(fn (Reflection $r): bool => $r->is($reflection));

        return view('site.journal.show', [
            'reflection' => $reflection,
            'resolution' => $reflection->resolution?->isVisibleTo($user) ? $reflection->resolution : null,
            'resolves' => $reflection->resolvedDoubts()->visibleTo($user)->get(),
            'newer' => $index > 0 ? $siblings[$index - 1] : null,
            'older' => $siblings[$index + 1] ?? null,
        ]);
    }
}
