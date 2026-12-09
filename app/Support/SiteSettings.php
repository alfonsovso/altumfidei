<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Typed access to the site settings, with their defaults.
 */
final class SiteSettings
{
    /** @var array<string, bool> */
    public const DEFAULTS = [
        // Spanish is always on; English can be switched off from the panel.
        'english_enabled' => true,
        'comments_enabled' => true,
        'comments_require_approval' => true,
        'corrections_enabled' => true,
        'ratings_enabled' => true,
        'reader_questions_enabled' => true,
        'prayer_wall_enabled' => true,
        'intentions_require_approval' => true,
    ];

    public static function get(string $key): bool
    {
        return (bool) Setting::get($key, self::DEFAULTS[$key] ?? false);
    }

    /**
     * @return array<string, bool>
     */
    public static function all(): array
    {
        $values = [];

        foreach (array_keys(self::DEFAULTS) as $key) {
            $values[$key] = self::get($key);
        }

        return $values;
    }

    public static function englishEnabled(): bool
    {
        return self::get('english_enabled');
    }

    public static function commentsEnabled(): bool
    {
        return self::get('comments_enabled');
    }

    public static function commentsRequireApproval(): bool
    {
        return self::get('comments_require_approval');
    }

    public static function correctionsEnabled(): bool
    {
        return self::get('corrections_enabled');
    }

    public static function ratingsEnabled(): bool
    {
        return self::get('ratings_enabled');
    }

    public static function readerQuestionsEnabled(): bool
    {
        return self::get('reader_questions_enabled');
    }

    public static function prayerWallEnabled(): bool
    {
        return self::get('prayer_wall_enabled');
    }

    public static function intentionsRequireApproval(): bool
    {
        return self::get('intentions_require_approval');
    }
}
