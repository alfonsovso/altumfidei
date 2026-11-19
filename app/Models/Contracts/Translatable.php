<?php

namespace App\Models\Contracts;

use App\Models\Concerns\HasTranslations;

/**
 * A model whose attributes are stored as {"es": "...", "en": "..."} JSON objects.
 *
 * @see HasTranslations
 */
interface Translatable
{
    public function translate(string $attribute, ?string $locale = null): ?string;

    /**
     * @return array<int, string>
     */
    public function getTranslatableAttributes(): array;
}
