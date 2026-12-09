<?php

namespace App\Models;

use App\Enums\ChurchCategory;
use App\Enums\RiteFamily;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * The diversity of the Catholic Church: the Churches sui iuris and their rites, the religious
 * orders and the ecclesial movements.
 *
 * @property int $id
 * @property string $slug
 * @property ChurchCategory $category
 * @property RiteFamily|null $tradition
 * @property string|null $founded
 * @property string|null $url
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['slug', 'category', 'tradition', 'name', 'summary', 'description', 'founded', 'url', 'position', 'is_published'])]
class ChurchEntity extends Model implements Translatable
{
    use HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['name', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'category' => ChurchCategory::class,
            'tradition' => RiteFamily::class,
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<ChurchEntity>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<ChurchEntity>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function label(): string
    {
        return (string) $this->translate('name');
    }
}
