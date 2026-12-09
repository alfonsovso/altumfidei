<?php

use App\Models\SiteSection;
use App\Models\UiText;
use App\Support\Roman;

if (! function_exists('site_section')) {
    /**
     * Active editable section of a public page, or null when missing/disabled.
     */
    function site_section(string $key): ?SiteSection
    {
        return SiteSection::findByKey($key);
    }
}

if (! function_exists('roman')) {
    /**
     * Roman numeral (I, II, III…) for sacred-style numbering.
     */
    function roman(int $number): string
    {
        return Roman::numeral($number);
    }
}

if (! function_exists('ui')) {
    /**
     * Editable interface text (database override, then lang/{locale}/site.php).
     *
     * @param  array<string, string|int>  $replace
     */
    function ui(string $key, array $replace = []): string
    {
        return UiText::resolve($key, null, $replace);
    }
}

if (! function_exists('model_asset')) {
    /**
     * URL of a file in public/models with its modification time as version, so a re-exported
     * model reaches visitors instead of the copy in their browser cache.
     */
    function model_asset(string $file): string
    {
        $path = public_path('models/'.$file);

        return asset('models/'.$file).(is_file($path) ? '?v='.filemtime($path) : '');
    }
}
