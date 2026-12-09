<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\SiteSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Once;

/**
 * Editable block of a public page (hero, intro, quote, CTA...).
 *
 * @property int $id
 * @property string $key
 * @property string $page
 * @property string|null $cta_url
 * @property string|null $image_path
 * @property int $position
 * @property bool $is_active
 */
#[Fillable(['key', 'page', 'eyebrow', 'title', 'subtitle', 'body', 'cta_label', 'cta_url', 'image_path', 'position', 'is_active'])]
class SiteSection extends Model implements Translatable
{
    /** @use HasFactory<SiteSectionFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    public const CACHE_KEY = 'site_sections.all';

    /** @var array<int, string> */
    protected array $translatable = ['eyebrow', 'title', 'subtitle', 'body', 'cta_label'];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
        static::restored(fn () => static::flushCache());
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Once::flush();
    }

    /**
     * All sections keyed by their `key`, memoized for the current request.
     *
     * @return Collection<array-key, SiteSection>
     */
    public static function cachedByKey(): Collection
    {
        // Only plain arrays are cached (config cache.serializable_classes = false), then hydrated.
        return once(fn (): Collection => static::hydrate(Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->orderBy('position')->get()->map(fn (SiteSection $section): array => $section->getAttributes())->all(),
        ))->keyBy('key'));
    }

    public static function findByKey(string $key): ?self
    {
        $section = static::cachedByKey()->get($key);

        return $section?->is_active ? $section : null;
    }

    /**
     * @return array<string, string>
     */
    public static function pages(): array
    {
        return [
            'home' => __('admin.pages.home'),
            'route' => __('admin.pages.route'),
            'saints' => __('admin.pages.saints'),
            'graph' => __('admin.pages.graph'),
            'about' => __('admin.pages.about'),
            'journal' => __('admin.pages.journal'),
            'library' => __('admin.pages.library'),
            'community' => __('admin.pages.community'),
            'school' => __('admin.pages.school'),
            'prayer' => __('admin.pages.prayer'),
            'layout' => __('admin.pages.layout'),
        ];
    }
}
