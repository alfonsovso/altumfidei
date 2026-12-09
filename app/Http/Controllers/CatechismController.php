<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CatechismIndex;
use App\Support\CatechismParagraphs;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Cross-reference of the Catechism: which pages of the site cite each paragraph.
 */
class CatechismController extends Controller
{
    public function index(Request $request): View
    {
        $index = new CatechismIndex($request->user() instanceof User ? $request->user() : null);

        return view('site.catechism.index', [
            'parts' => $index->byPart(),
            'total' => count($index->all()),
        ]);
    }

    public function show(Request $request, int $number): View
    {
        abort_unless(CatechismParagraphs::isValid($number), 404);

        $index = new CatechismIndex($request->user() instanceof User ? $request->user() : null);
        $numbers = array_keys($index->all());
        $position = array_search($number, $numbers, true);

        return view('site.catechism.show', [
            'number' => $number,
            'part' => CatechismParagraphs::partOf($number),
            'items' => collect($index->for($number))->groupBy('kind'),
            'previous' => $position !== false && $position > 0 ? $numbers[$position - 1] : null,
            'next' => $position !== false ? ($numbers[$position + 1] ?? null) : null,
        ]);
    }

    /**
     * The "go to paragraph" form.
     */
    public function go(Request $request): RedirectResponse
    {
        $number = $request->integer('n');

        return CatechismParagraphs::isValid($number)
            ? redirect()->route('catechism.show', $number)
            : redirect()->route('catechism.index');
    }
}
