<?php

namespace App\Http\Controllers;

use App\Enums\NoteKind;
use App\Models\PersonalNote;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * "My notebook": a private space for each reader. Nobody else, not even the panel, lists it.
 */
class PersonalNoteController extends Controller
{
    /** Fields of the guided kinds, stored in the "data" column. */
    public const GUIDED_FIELDS = [
        'lectio' => ['passage', 'lectio', 'meditatio', 'oratio', 'contemplatio'],
        'discernment' => ['situation', 'consolation', 'desolation', 'decision'],
    ];

    public function index(Request $request): View
    {
        $kind = NoteKind::tryFrom((string) $request->query('tipo'));

        return view('site.notes.index', [
            'notes' => $this->user($request)->personalNotes()
                ->when($kind, fn ($q) => $q->where('kind', $kind))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'kind' => $kind,
            'newKind' => NoteKind::tryFrom((string) $request->query('nueva')) ?? NoteKind::Free,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $note = $this->user($request)->personalNotes()->create($data);

        return redirect()->route('notes.edit', $note)->with('status', ui('notes.saved'));
    }

    public function edit(Request $request, PersonalNote $note): View
    {
        $this->authorizeOwner($request, $note);

        return view('site.notes.edit', [
            'note' => $note,
        ]);
    }

    public function update(Request $request, PersonalNote $note): RedirectResponse
    {
        $this->authorizeOwner($request, $note);

        $data = $this->validated($request);
        unset($data['kind']);
        $note->update($data);

        return redirect()->route('notes.edit', $note)->with('status', ui('notes.saved'));
    }

    public function destroy(Request $request, PersonalNote $note): RedirectResponse
    {
        $this->authorizeOwner($request, $note);

        $note->delete();

        return redirect()->route('notes.index')->with('status', ui('notes.deleted'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'kind' => ['nullable', Rule::enum(NoteKind::class)],
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:20000'],
            'data' => ['nullable', 'array'],
            'data.*' => ['nullable', 'string', 'max:5000'],
        ]);

        $kind = NoteKind::tryFrom((string) ($data['kind'] ?? '')) ?? NoteKind::Free;
        $fields = self::GUIDED_FIELDS[$kind->value] ?? [];

        // Keep only the fields that belong to the kind of note.
        $guided = array_intersect_key($data['data'] ?? [], array_flip($fields));

        if (blank($data['title'] ?? null) && blank($data['body'] ?? null) && array_filter($guided) === []) {
            throw ValidationException::withMessages(['body' => ui('notes.empty_error')]);
        }

        return [
            'kind' => $kind,
            'title' => $data['title'] ?? null,
            'body' => $data['body'] ?? null,
            'data' => $fields === [] ? null : $guided,
        ];
    }

    private function authorizeOwner(Request $request, PersonalNote $note): void
    {
        abort_unless($note->user_id === $this->user($request)->id, 404);
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
