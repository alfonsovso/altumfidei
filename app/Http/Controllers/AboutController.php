<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * "My path of faith": the author's testimony (Filament → Site sections, page "about") and the
 * timeline of milestones, each with the journal entries that belong to it.
 */
class AboutController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user() instanceof User ? $request->user() : null;

        return view('site.about', [
            'milestones' => Milestone::query()
                ->published()
                ->chronological()
                ->with(['reflections' => fn ($q) => $q->visibleTo($user)->latestFirst()])
                ->get(),
        ]);
    }
}
