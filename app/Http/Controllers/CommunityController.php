<?php

namespace App\Http\Controllers;

use App\Enums\Authority;
use App\Enums\CommentKind;
use App\Enums\DoubtStatus;
use App\Enums\ReflectionType;
use App\Models\Comment;
use App\Models\Contracts\Commentable;
use App\Models\PrayerIntention;
use App\Models\Question;
use App\Models\Rating;
use App\Models\Reflection;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * The open part of the site: comments, replies, corrections, ratings and readers' questions.
 */
class CommunityController extends Controller
{
    public function index(): View
    {
        return view('site.community.index', [
            'comments' => Comment::query()
                ->where('is_approved', true)
                ->with(['user', 'commentable'])
                ->latest()
                ->limit(12)
                ->get()
                ->filter(fn (Comment $comment): bool => $comment->commentable instanceof Commentable && $comment->commentable->isOpenToCommunity()),
            'doubts' => Reflection::query()
                ->published()
                ->where('type', ReflectionType::Doubt)
                ->where('doubt_status', DoubtStatus::Open)
                ->latestFirst()
                ->limit(6)
                ->get(),
            'readerQuestions' => Question::query()
                ->published()
                ->whereNotNull('user_id')
                ->latest()
                ->limit(6)
                ->get(),
            'intentions' => SiteSettings::prayerWallEnabled()
                ? PrayerIntention::query()->approved()->latest()->limit(3)->get()
                : collect(),
        ]);
    }

    public function guidelines(): View
    {
        return view('site.community.guidelines');
    }

    public function comment(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(SiteSettings::commentsEnabled(), 404);

        $target = $this->target($type, $id);
        $user = $this->user($request);

        $kinds = SiteSettings::correctionsEnabled() ? [CommentKind::Comment->value, CommentKind::Correction->value] : [CommentKind::Comment->value];

        $data = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
            'kind' => ['nullable', Rule::in($kinds)],
            'source' => ['nullable', 'string', 'max:500'],
            'parent_id' => [
                'nullable',
                'integer',
                // Replies go one level deep, under a comment of the same page.
                Rule::exists('comments', 'id')
                    ->where('commentable_type', $target->getMorphClass())
                    ->where('commentable_id', $target->getKey())
                    ->whereNull('parent_id')
                    ->whereNull('deleted_at'),
            ],
        ]);

        $kind = CommentKind::tryFrom((string) ($data['kind'] ?? '')) ?? CommentKind::Comment;
        $approved = $user->isPanelUser() || ! SiteSettings::commentsRequireApproval();

        Comment::query()->create([
            'commentable_type' => $target->getMorphClass(),
            'commentable_id' => $target->getKey(),
            'parent_id' => $data['parent_id'] ?? null,
            'user_id' => $user->id,
            'kind' => isset($data['parent_id']) ? CommentKind::Comment : $kind,
            'body' => $data['body'],
            'source' => $kind === CommentKind::Correction ? ($data['source'] ?? null) : null,
            'is_approved' => $approved,
        ]);

        $message = match (true) {
            ! $approved => ui('comments.pending'),
            $kind === CommentKind::Correction => ui('comments.correction_sent'),
            default => ui('comments.published'),
        };

        return redirect()->to($target->communityUrl().'#community')->with('community_status', $message);
    }

    public function rate(Request $request, string $type, int $id): RedirectResponse
    {
        abort_unless(SiteSettings::ratingsEnabled(), 404);

        $target = $this->target($type, $id);
        $user = $this->user($request);

        $data = $request->validate([
            'stars' => ['required', 'integer', 'between:1,5'],
        ]);

        Rating::query()->updateOrCreate(
            ['user_id' => $user->id, 'rateable_type' => $target->getMorphClass(), 'rateable_id' => $target->getKey()],
            ['stars' => $data['stars']],
        );

        return redirect()->to($target->communityUrl().'#community')->with('community_status', ui('ratings.thanks'));
    }

    /**
     * A reader sends a question or doubt. It arrives unpublished; it is answered from the panel.
     */
    public function ask(Request $request): RedirectResponse
    {
        abort_unless(SiteSettings::readerQuestionsEnabled(), 404);

        $user = $this->user($request);

        $data = $request->validate([
            'question' => ['required', 'string', 'min:10', 'max:500'],
            'details' => ['nullable', 'string', 'max:3000'],
        ]);

        $locale = app()->getLocale();

        Question::query()->create([
            'user_id' => $user->id,
            'slug' => Str::limit(Str::slug($data['question']), 60, '').'-'.Str::lower(Str::random(5)),
            // The details stay with the question so the author can read them before answering.
            'question' => [$locale => trim($data['question'].(filled($data['details'] ?? null) ? '

'.$data['details'] : ''))],
            'authority' => Authority::Teaching,
            'position' => 1000,
            'is_published' => false,
        ]);

        return redirect()->to(route('community.index').'#ask')->with('community_status', ui('community.ask.sent'));
    }

    /**
     * @return Model&Commentable
     */
    private function target(string $type, int $id): Model
    {
        $class = Relation::getMorphedModel($type);

        abort_unless($class !== null && is_subclass_of($class, Commentable::class), 404);

        /** @var Model&Commentable $target */
        $target = $class::query()->findOrFail($id);

        abort_unless($target->isOpenToCommunity(), 404);

        return $target;
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $user;
    }
}
