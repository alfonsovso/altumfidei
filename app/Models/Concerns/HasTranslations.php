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

        foreach ([$locale, Locales::PRIMARY, config('app.fallback_locale'), ...Locales::all()] as $candidate) {
            if (filled($values[$candidate] ?? null)) {
                return $values[$candidate];
            }
        }

        return null;
    }

    /**
     * Setting a translatable attribute keeps the locales that are not given, so saving a form
     * while English is switched off never wipes the English texts.
     */
    public function setAttribute($key, $value)
    {
        if (is_array($value) && in_array($key, $this->getTranslatableAttributes(), true)) {
            $current = $this->getAttribute($key);

            if (is_array($current)) {
                $value = array_replace($current, $value);
            }
        }

        return parent::setAttribute($key, $value);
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
            foreach (Locales::all() as $locale) {
                $query->orWhere("{$attribute}->{$locale}", 'like', "%{$search}%");
            }
        });
    }
}
