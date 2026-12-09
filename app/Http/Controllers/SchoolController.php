<?php

namespace App\Http\Controllers;

use App\Enums\ChurchCategory;
use App\Models\ChurchEntity;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\PapalDocument;
use App\Models\Pope;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The school: courses with lessons and self-check quizzes, the Catholic family of Churches,
 * rites, orders and movements, and what the popes have taught.
 */
class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::query()->published()->ordered()
            ->withCount(['lessons' => fn ($q) => $q->where('is_published', true)])
            ->get();

        return view('site.school.index', [
            'courses' => $courses,
            'completed' => $this->completedLessonIds($request),
            'lessonIds' => Lesson::query()->where('is_published', true)->get(['id', 'course_id'])->groupBy('course_id')->map->pluck('id'),
            'churchesCount' => ChurchEntity::query()->published()->where('category', ChurchCategory::Church)->count(),
            'communitiesCount' => ChurchEntity::query()->published()->where('category', '!=', ChurchCategory::Church)->count(),
            'popesCount' => Pope::query()->published()->count(),
            'documentsCount' => PapalDocument::query()->published()->count(),
        ]);
    }

    public function course(Request $request, Course $course): View
    {
        abort_unless($course->is_published, 404);

        return view('site.school.course', [
            'course' => $course,
            'lessons' => $course->lessons()->where('is_published', true)->get(),
            'completed' => $this->completedLessonIds($request),
        ]);
    }

    public function lesson(Request $request, Course $course, Lesson $lesson): View
    {
        abort_unless($lesson->isOpenToCommunity(), 404);

        $lessons = $course->lessons()->where('is_published', true)->get(['id', 'course_id', 'slug', 'title', 'position']);
        $index = (int) $lessons->search(fn (Lesson $l): bool => $l->is($lesson));

        return view('site.school.lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'lessons' => $lessons,
            'previous' => $index > 0 ? $lessons[$index - 1] : null,
            'next' => $lessons[$index + 1] ?? null,
            'number' => $index + 1,
            'isCompleted' => $this->completedLessonIds($request)->contains($lesson->id),
        ]);
    }

    public function complete(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->isOpenToCommunity(), 404);

        $user = $request->user();
        abort_if($user === null, 403);

        DB::table('lesson_completions')->updateOrInsert(
            ['user_id' => $user->getAuthIdentifier(), 'lesson_id' => $lesson->id],
            ['completed_at' => now()],
        );

        $next = $course->lessons()->where('is_published', true)->where('position', '>', $lesson->position)->first();

        return redirect()
            ->to($next ? route('school.lesson', [$course, $next]) : route('school.course', $course))
            ->with('status', $next ? ui('school.lesson_done') : ui('school.course_done'));
    }

    public function churches(): View
    {
        $entities = ChurchEntity::query()->published()->ordered()->get();

        return view('site.school.churches', [
            'churches' => $entities->where('category', ChurchCategory::Church)
                ->groupBy(fn (ChurchEntity $church): string => $church->tradition->value ?? 'latin'),
            'orders' => $entities->where('category', ChurchCategory::Order),
            'movements' => $entities->where('category', ChurchCategory::Movement),
        ]);
    }

    public function popes(): View
    {
        return view('site.school.popes', [
            'popes' => Pope::query()->published()
                ->withCount(['documents' => fn ($q) => $q->where('is_published', true)])
                ->orderByDesc('start_year')
                ->get(),
        ]);
    }

    public function pope(Pope $pope): View
    {
        abort_unless($pope->is_published, 404);

        return view('site.school.pope', [
            'pope' => $pope,
            'documents' => $pope->documents()->where('is_published', true)->get(),
        ]);
    }

    public function document(Pope $pope, PapalDocument $document): View
    {
        abort_unless($pope->is_published && $document->is_published, 404);

        return view('site.school.document', [
            'pope' => $pope,
            'document' => $document,
            'others' => $pope->documents()->where('is_published', true)->whereKeyNot($document->id)->get(),
        ]);
    }

    /**
     * @return Collection<int, int>
     */
    private function completedLessonIds(Request $request): Collection
    {
        $user = $request->user();

        if ($user === null) {
            return collect();
        }

        return DB::table('lesson_completions')->where('user_id', $user->getAuthIdentifier())->pluck('lesson_id')->map(fn ($id): int => (int) $id);
    }
}
