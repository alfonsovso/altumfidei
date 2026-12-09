<?php

namespace App\Models;

use App\Enums\ResourceKind;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\LearningResourceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A book, document, podcast or site recommended for studying the faith.
 *
 * @property int $id
 * @property ResourceKind $kind
 * @property string|null $author
 * @property string|null $url
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['kind', 'title', 'author', 'url', 'description', 'position', 'is_published'])]
class LearningResource extends Model implements Translatable
{
    /** @use HasFactory<LearningResourceFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'description'];

    protected function casts(): array
    {
        return [
            'kind' => ResourceKind::class,
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<LearningResource>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<LearningResource>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public function label(): string
    {
        return (string) $this->translate('title');
    }
}
