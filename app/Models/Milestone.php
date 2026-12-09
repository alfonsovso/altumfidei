<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A moment of the author's path of faith, shown on the "My path" timeline.
 *
 * @property int $id
 * @property CarbonInterface|null $happened_on
 * @property string|null $period free label such as "Infancia" or "2015"
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['happened_on', 'period', 'title', 'body', 'position', 'is_published'])]
class Milestone extends Model implements Translatable
{
    use HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'body'];

    protected function casts(): array
    {
        return [
            'happened_on' => 'date',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Reflection, $this>
     */
    public function reflections(): HasMany
    {
        return $this->hasMany(Reflection::class);
    }

    /**
     * @param  Builder<Milestone>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<Milestone>  $query
     */
    public function scopeChronological(Builder $query): void
    {
        $query->orderBy('position')->orderBy('happened_on')->orderBy('id');
    }

    public function when(): ?string
    {
        return $this->period ?: $this->happened_on?->isoFormat('LL');
    }

    public function label(): string
    {
        return (string) $this->translate('title');
    }
}
