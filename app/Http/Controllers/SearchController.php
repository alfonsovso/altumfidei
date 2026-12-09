<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CatechismParagraphs;
use App\Support\ReadingProgress;
use App\Support\SiteSearch;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request, ReadingProgress $progress): View
    {
        $query = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $user = $request->user() instanceof User ? $request->user() : null;

        $search = new SiteSearch($user, $progress->readTopicIds(), $progress->unlocksEverything());

        // "27" or "CIC 27" also offers the paragraph page.
        $paragraph = preg_match('/^(?:(?:CIC|CCC)\s*)?(\d{1,4})$/i', $query, $m) && CatechismParagraphs::isValid((int) $m[1]) ? (int) $m[1] : null;

        return view('site.search', [
            'query' => $query,
            'results' => $search->search($query),
            'paragraph' => $paragraph,
            'tooShort' => $query !== '' && mb_strlen($query) < SiteSearch::MIN_LENGTH,
        ]);
    }
}
