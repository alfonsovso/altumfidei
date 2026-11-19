<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $stage_id
 * @property string $slug
 * @property int $position
 * @property bool $is_published
 * @property array<int, array{title?: string|null, author?: string|null, url?: string|null, note?: array<string, string|null>|null}>|null $sources
 * @property-read Stage|null $stage stage may be in the trash
 */
#[Fillable(['stage_id', 'slug', 'title', 'summary', 'content', 'sources', 'position', 'is_published'])]
class Topic extends Model implements Translatable
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'summary', 'content'];

    protected function casts(): array
    {
        return [
            'sources' => 'array',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Stage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    /**
     * @return BelongsToMany<KnowledgeNode, $this>
     */
    public function nodes(): BelongsToMany
    {
        return $this->belongsToMany(KnowledgeNode::class);
    }

    /**
     * Saints unlocked in the gallery when this topic is read.
     *
     * @return BelongsToMany<Saint, $this>
     */
    public function saints(): BelongsToMany
    {
        return $this->belongsToMany(Saint::class);
    }

    /**
     * @param  Builder<Topic>  $query
     */
    public function scopePublished(Builder $query): void
    {
        // A topic is only public while its stage is published and not in the trash.
        $query->where('is_published', true)
            ->whereHas('stage', fn (Builder $stage) => $stage->where('is_published', true));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
