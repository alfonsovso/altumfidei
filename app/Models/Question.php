<?php

namespace App\Models;

use App\Enums\Authority;
use App\Models\Concerns\HasCatechismRefs;
use App\Models\Concerns\HasCommunity;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Commentable;
use App\Models\Contracts\Translatable;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A question or doubt met along the way, and how it was answered. Readers can send their own
 * questions too: they arrive unpublished, with the asker in user_id.
 *
 * @property int $id
 * @property int|null $topic_id
 * @property int|null $user_id
 * @property Authority $authority
 * @property string $slug
 * @property array<int, int>|null $catechism_refs
 * @property int $position
 * @property bool $is_published
 * @property-read Topic|null $topic
 * @property-read User|null $asker
 */
#[Fillable(['topic_id', 'user_id', 'authority', 'slug', 'question', 'answer', 'catechism_refs', 'position', 'is_published'])]
class Question extends Model implements Commentable, Translatable
{
    /** @use HasFactory<QuestionFactory> */
    use HasCatechismRefs, HasCommunity, HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['question', 'answer'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'authority' => 'teaching',
    ];

    protected function casts(): array
    {
        return [
            'authority' => Authority::class,
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Topic, $this>
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function asker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function communityAlias(): string
    {
        return 'question';
    }

    public function isOpenToCommunity(): bool
    {
        return $this->is_published;
    }

    public function communityUrl(): string
    {
        return route('questions.show', $this);
    }

    public function isAnswered(): bool
    {
        return filled(strip_tags((string) $this->translate('answer')));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @param  Builder<Question>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<Question>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function label(): string
    {
        return (string) $this->translate('question');
    }
}
