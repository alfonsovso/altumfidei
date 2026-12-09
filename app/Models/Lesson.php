<?php

namespace App\Models;

use App\Enums\Authority;
use App\Models\Concerns\HasCatechismRefs;
use App\Models\Concerns\HasCommunity;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Commentable;
use App\Models\Contracts\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A lesson of a course, with an optional self-check quiz.
 *
 * @property int $id
 * @property int $course_id
 * @property string $slug
 * @property Authority $authority
 * @property string|null $scripture_refs
 * @property array<int, int>|null $catechism_refs
 * @property array<int, array{question?: array<string, string|null>, options?: array<int, array{text?: array<string, string|null>, correct?: bool}>, explanation?: array<string, string|null>}>|null $quiz
 * @property int $position
 * @property bool $is_published
 * @property-read Course|null $course
 */
#[Fillable(['course_id', 'slug', 'title', 'summary', 'content', 'authority', 'catechism_refs', 'scripture_refs', 'quiz', 'position', 'is_published'])]
class Lesson extends Model implements Commentable, Translatable
{
    use HasCatechismRefs, HasCommunity, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'summary', 'content'];

    protected function casts(): array
    {
        return [
            'authority' => Authority::class,
            'quiz' => 'array',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @param  Builder<Lesson>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereHas('course', fn (Builder $course) => $course->where('is_published', true));
    }

    /**
     * Quiz questions in the current locale, ready for the view.
     *
     * @return array<int, array{question: string, options: array<int, array{text: string, correct: bool}>, explanation: string|null}>
     */
    public function quizFor(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $pick = fn (?array $values): ?string => $values[$locale] ?? collect($values ?? [])->filter()->first();

        return collect($this->quiz ?? [])
            ->map(fn (array $item): array => [
                'question' => (string) $pick($item['question'] ?? null),
                'options' => collect($item['options'] ?? [])
                    ->map(fn (array $option): array => ['text' => (string) $pick($option['text'] ?? null), 'correct' => (bool) ($option['correct'] ?? false)])
                    ->filter(fn (array $option): bool => $option['text'] !== '')
                    ->values()
                    ->all(),
                'explanation' => $pick($item['explanation'] ?? null),
            ])
            ->filter(fn (array $item): bool => $item['question'] !== '' && count($item['options']) > 1)
            ->values()
            ->all();
    }

    public static function communityAlias(): string
    {
        return 'lesson';
    }

    public function isOpenToCommunity(): bool
    {
        return $this->is_published && (bool) $this->course?->is_published;
    }

    public function communityUrl(): string
    {
        return route('school.lesson', [$this->course, $this]);
    }

    public function label(): string
    {
        return (string) $this->translate('title');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
