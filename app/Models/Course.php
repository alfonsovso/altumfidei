<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A course of the school: an ordered set of lessons.
 *
 * @property int $id
 * @property string $slug
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['slug', 'title', 'summary', 'description', 'position', 'is_published'])]
class Course extends Model implements Translatable
{
    use HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Lesson, $this>
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('position')->orderBy('id');
    }

    /**
     * @param  Builder<Course>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<Course>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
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
