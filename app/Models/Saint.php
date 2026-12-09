<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\SaintFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * A saint of the gallery. Locked until the reader has read one of its linked topics.
 *
 * @property int $id
 * @property string $slug
 * @property string|null $feast_day
 * @property int|null $feast_month
 * @property int|null $feast_day_number
 * @property string|null $lifespan
 * @property string|null $portrait_path
 * @property array<int, string>|null $gallery
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['slug', 'name', 'epithet', 'patronage', 'biography', 'quote', 'feast_day', 'feast_month', 'feast_day_number', 'lifespan', 'portrait_path', 'gallery', 'position', 'is_published'])]
class Saint extends Model implements Translatable
{
    /** @use HasFactory<SaintFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['name', 'epithet', 'patronage', 'biography', 'quote'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'feast_month' => 'integer',
            'feast_day_number' => 'integer',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Topics whose reading unlocks this saint.
     *
     * @return BelongsToMany<Topic, $this>
     */
    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(Topic::class);
    }

    /**
     * @param  Builder<Saint>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<Saint>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * Saints whose feast falls on the given date.
     *
     * @param  Builder<Saint>  $query
     */
    public function scopeFeastOn(Builder $query, Carbon $date): void
    {
        $query->where('feast_month', $date->month)->where('feast_day_number', $date->day);
    }

    /**
     * Next occurrence of the feast on or after the given date, or null when the date is unknown.
     */
    public function nextFeast(Carbon $from): ?Carbon
    {
        if (! $this->feast_month || ! $this->feast_day_number || ! checkdate($this->feast_month, $this->feast_day_number, 2024)) {
            return null;
        }

        $from = $from->copy()->startOfDay();

        for ($year = $from->year; $year <= $from->year + 4; $year++) {
            if (checkdate($this->feast_month, $this->feast_day_number, $year)) {
                $date = Carbon::create($year, $this->feast_month, $this->feast_day_number);

                if ($date !== null && $date->gte($from)) {
                    return $date;
                }
            }
        }

        return null;
    }

    /**
     * Unlocked when it has no linked topics or any of them has been read.
     *
     * @param  array<int, int>  $readTopicIds
     */
    public function isUnlockedFor(array $readTopicIds): bool
    {
        $topicIds = $this->relationLoaded('topics') ? $this->topics->pluck('id') : $this->topics()->pluck('topics.id');

        return $topicIds->isEmpty() || $topicIds->intersect($readTopicIds)->isNotEmpty();
    }

    public function label(): string
    {
        return (string) $this->translate('name');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
