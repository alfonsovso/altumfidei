<?php

namespace App\Models;

use App\Enums\Authority;
use App\Enums\DoubtStatus;
use App\Enums\ReflectionType;
use App\Models\Concerns\HasCatechismRefs;
use App\Models\Concerns\HasCommunity;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Commentable;
use App\Models\Contracts\Translatable;
use Carbon\CarbonInterface;
use Database\Factories\ReflectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An entry of the faith journal. Unpublished entries are private notes.
 *
 * @property int $id
 * @property int|null $topic_id
 * @property ReflectionType $type
 * @property DoubtStatus|null $doubt_status
 * @property int|null $resolution_id
 * @property int|null $milestone_id
 * @property Authority $authority
 * @property string $slug
 * @property string|null $scripture_refs
 * @property array<int, int>|null $catechism_refs
 * @property bool $is_published
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $created_at
 * @property-read Topic|null $topic
 * @property-read Reflection|null $resolution the entry that answers this doubt
 * @property-read Milestone|null $milestone
 */
#[Fillable(['topic_id', 'type', 'doubt_status', 'resolution_id', 'milestone_id', 'authority', 'slug', 'title', 'excerpt', 'body', 'catechism_refs', 'scripture_refs', 'is_published', 'published_at'])]
class Reflection extends Model implements Commentable, Translatable
{
    /** @use HasFactory<ReflectionFactory> */
    use HasCatechismRefs, HasCommunity, HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'excerpt', 'body'];

    /** @var array<string, mixed> */
    protected $attributes = [
        'type' => 'reflection',
        'authority' => 'opinion',
    ];

    protected function casts(): array
    {
        return [
            'type' => ReflectionType::class,
            'doubt_status' => DoubtStatus::class,
            'authority' => Authority::class,
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Reflection $reflection): void {
            if ($reflection->is_published && $reflection->published_at === null) {
                $reflection->published_at = now();
            }

            // Every doubt is open until it is marked as resolved; other entries carry no status.
            if ($reflection->type === ReflectionType::Doubt) {
                $reflection->doubt_status ??= DoubtStatus::Open;
            } else {
                $reflection->doubt_status = null;
            }
        });
    }

    /**
     * @return BelongsTo<Topic, $this>
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * @return BelongsTo<Reflection, $this>
     */
    public function resolution(): BelongsTo
    {
        return $this->belongsTo(Reflection::class, 'resolution_id');
    }

    /**
     * Doubts answered by this entry.
     *
     * @return HasMany<Reflection, $this>
     */
    public function resolvedDoubts(): HasMany
    {
        return $this->hasMany(Reflection::class, 'resolution_id');
    }

    /**
     * @return BelongsTo<Milestone, $this>
     */
    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }

    public static function communityAlias(): string
    {
        return 'reflection';
    }

    public function isOpenToCommunity(): bool
    {
        return $this->is_published;
    }

    public function communityUrl(): string
    {
        return route('journal.show', $this);
    }

    /**
     * @param  Builder<Reflection>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Published entries for everyone; private notes too for the panel team.
     *
     * @param  Builder<Reflection>  $query
     */
    public function scopeVisibleTo(Builder $query, ?User $user): void
    {
        if (! $user?->isPanelUser()) {
            $query->where('is_published', true);
        }
    }

    /**
     * @param  Builder<Reflection>  $query
     */
    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('created_at')->orderByDesc('id');
    }

    public function isVisibleTo(?User $user): bool
    {
        return $this->is_published || (bool) $user?->isPanelUser();
    }

    public function date(): ?CarbonInterface
    {
        return $this->published_at ?? $this->created_at;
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
