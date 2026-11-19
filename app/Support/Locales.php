<?php

namespace App\Support;

class Locales
{
    /**
     * @return array<int, string>
     */
    public static function supported(): array
    {
        return config('app.supported_locales', ['es', 'en']);
    }

    public static function isSupported(?string $locale): bool
    {
        return $locale !== null && in_array($locale, self::supported(), true);
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return ['es' => 'Español', 'en' => 'English'];
    }
}
