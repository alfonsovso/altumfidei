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
 * @property int $id
 * @property string $slug
 * @property string|null $birth_name
 * @property int $start_year
 * @property int|null $end_year
 * @property string|null $portrait_path
 * @property bool $is_published
 */
#[Fillable(['slug', 'name', 'birth_name', 'start_year', 'end_year', 'summary', 'biography', 'portrait_path', 'is_published'])]
class Pope extends Model implements Translatable
{
    use HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['name', 'summary', 'biography'];

    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return HasMany<PapalDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(PapalDocument::class)->orderBy('year')->orderBy('id');
    }

    /**
     * @param  Builder<Pope>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function pontificate(): string
    {
        return $this->start_year.' – '.($this->end_year ?? '');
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
