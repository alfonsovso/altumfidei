<?php

namespace App\Models;

use App\Enums\PrayerCategory;
use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\PrayerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $slug
 * @property PrayerCategory $category
 * @property string|null $latin_text
 * @property int $position
 * @property bool $is_published
 */
#[Fillable(['slug', 'category', 'title', 'text', 'latin_text', 'note', 'position', 'is_published'])]
class Prayer extends Model implements Translatable
{
    /** @use HasFactory<PrayerFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    /** @var array<int, string> */
    protected array $translatable = ['title', 'text', 'note'];

    protected function casts(): array
    {
        return [
            'category' => PrayerCategory::class,
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Prayer>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * @param  Builder<Prayer>  $query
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
