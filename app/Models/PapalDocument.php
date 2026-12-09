<?php

namespace App\Models;

use App\Enums\DocumentKind;
use App\Models\Concerns\HasCatechismRefs;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An encyclical, exhortation or other document of a pope.
 *
 * @property int $id
 * @property int $pope_id
 * @property string $slug
 * @property DocumentKind $kind
 * @property int $year
 * @property string|null $url
 * @property array<int, int>|null $catechism_refs
 * @property bool $is_published
 * @property-read Pope|null $pope
 */
#[Fillable(['pope_id', 'slug', 'kind', 'title', 'subject', 'year', 'summary', 'quote', 'url', 'catechism_refs', 'is_published'])]
class PapalDocument extends Model implements Translatable
{
    use HasCatechismRefs, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'subject', 'summary', 'quote'];

    protected function casts(): array
    {
        return [
            'kind' => DocumentKind::class,
            'year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Pope, $this>
     */
    public function pope(): BelongsTo
    {
        return $this->belongsTo(Pope::class);
    }

    /**
     * @param  Builder<PapalDocument>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function label(): string
    {
        return (string) $this->translate('title');
    }
}
