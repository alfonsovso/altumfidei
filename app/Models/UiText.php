<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Contracts\Translatable;
use Database\Factories\UiTextFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Once;

/**
 * Editable interface label. Overrides the default string in lang/{locale}/site.php.
 *
 * @property int $id
 * @property string $key
 * @property string $group
 * @property array<string, string|null> $value
 */
#[Fillable(['key', 'group', 'value'])]
class UiText extends Model implements Translatable
{
    /** @use HasFactory<UiTextFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    public const CACHE_KEY = 'ui_texts.all';

    /** @var array<int, string> */
    protected array $translatable = ['value'];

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
     * Map of key => translations, memoized for the current request.
     *
     * @return array<string, array<string, string|null>>
     */
    public static function cachedMap(): array
    {
        return once(fn (): array => Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->get(['key', 'value'])->mapWithKeys(fn (UiText $text): array => [$text->key => $text->value])->all(),
        ));
    }

    /**
     * Resolve an interface text: database override first, then the language file.
     *
     * @param  array<string, string|int>  $replace
     */
    public static function resolve(string $key, ?string $locale = null, array $replace = []): string
    {
        $locale ??= app()->getLocale();
        $override = static::cachedMap()[$key][$locale] ?? null;

        if (blank($override)) {
            return (string) __('site.'.$key, $replace, $locale);
        }

        foreach ($replace as $search => $value) {
            $override = str_replace(':'.$search, (string) $value, $override);
        }

        return $override;
    }
}
