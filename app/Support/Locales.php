<?php

namespace App\Support;

class Locales
{
    /** Spanish is the primary language of the site and can never be switched off. */
    public const PRIMARY = 'es';

    /**
     * Every locale the site is translated into, enabled or not.
     *
     * @return array<int, string>
     */
    public static function all(): array
    {
        return config('app.supported_locales', ['es', 'en']);
    }

    /**
     * Locales currently offered to visitors and editors.
     *
     * @return array<int, string>
     */
    public static function supported(): array
    {
        return array_values(array_filter(
            self::all(),
            fn (string $locale): bool => $locale === self::PRIMARY || ($locale === 'en' && SiteSettings::englishEnabled()),
        ));
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && in_array($locale, self::supported(), true);
    }

    public static function hasChoice(): bool
    {
        return count(self::supported()) > 1;
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return ['es' => 'Español', 'en' => 'English'];
    }
}
