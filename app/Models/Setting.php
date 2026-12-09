<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Once;
use Throwable;

/**
 * A site-wide setting edited from Filament → Website → Site settings.
 *
 * @property int $id
 * @property string $key
 * @property mixed $value
 */
#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const CACHE_KEY = 'settings.all';

    protected function casts(): array
    {
        return [
            'value' => 'json',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Once::flush();
    }

    /**
     * Every stored value keyed by setting, memoized for the request.
     *
     * @return array<string, mixed>
     */
    public static function cachedMap(): array
    {
        return once(function (): array {
            try {
                return Cache::rememberForever(
                    self::CACHE_KEY,
                    fn (): array => Schema::hasTable('settings')
                        ? static::query()->get(['key', 'value'])->mapWithKeys(fn (Setting $s): array => [$s->key => $s->value])->all()
                        : [],
                );
            } catch (Throwable) {
                // No database yet (fresh install, package discovery…): use the defaults.
                return [];
            }
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, static::cachedMap()) ? static::cachedMap()[$key] : $default;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        static::flushCache();
    }
}
