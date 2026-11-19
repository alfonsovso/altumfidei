<?php

namespace App\Models\Concerns;

use App\Support\Locales;
use Illuminate\Database\Eloquent\Builder;

/**
 * Stores translatable attributes as JSON objects keyed by locale: {"es": "...", "en": "..."}.
 *
 * Models using this trait must declare a `$translatable` array property.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        foreach ($this->getTranslatableAttributes() as $attribute) {
            $this->mergeCasts([$attribute => 'array']);
        }
    }

    /**
     * @return array<int, string>
     */
    public function getTranslatableAttributes(): array
    {
        return $this->translatable;
    }

    /**
     * Get the value of a translatable attribute for the given (or current) locale,
     * falling back to the fallback locale and then to any available translation.
     */
    public function translate(string $attribute, ?string $locale = null): ?string
    {
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return $values === null ? null : (string) $values;
        }

        $locale ??= app()->getLocale();

        foreach ([$locale, config('app.fallback_locale'), ...Locales::supported()] as $candidate) {
            if (filled($values[$candidate] ?? null)) {
                return $values[$candidate];
            }
        }

        return null;
    }

    public function setTranslation(string $attribute, string $locale, ?string $value): static
    {
        $values = $this->getAttribute($attribute);
        $values = is_array($values) ? $values : [];
        $values[$locale] = $value;
        $this->setAttribute($attribute, $values);

        return $this;
    }

    /**
     * Search a translatable JSON column in every supported locale.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeWhereTranslationLike($query, string $attribute, string $search)
    {
        return $query->where(function ($query) use ($attribute, $search) {
            foreach (Locales::supported() as $locale) {
                $query->orWhere("{$attribute}->{$locale}", 'like', "%{$search}%");
            }
        });
    }
}
