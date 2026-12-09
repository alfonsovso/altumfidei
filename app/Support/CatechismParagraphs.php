<?php

namespace App\Support;

/**
 * The 2865 paragraphs of the Catechism of the Catholic Church and its four parts.
 */
final class CatechismParagraphs
{
    public const FIRST = 1;

    public const LAST = 2865;

    /** A range wider than this is ignored when parsing ("CIC 1-2865" is not a useful reference). */
    private const MAX_RANGE = 150;

    /**
     * Prologue and the four parts, with their first and last paragraphs.
     *
     * @return array<string, array{0: int, 1: int}>
     */
    public static function parts(): array
    {
        return [
            'prologue' => [1, 25],
            'creed' => [26, 1065],
            'sacraments' => [1066, 1690],
            'life' => [1691, 2557],
            'prayer' => [2558, 2865],
        ];
    }

    public static function partOf(int $number): ?string
    {
        foreach (self::parts() as $part => [$first, $last]) {
            if ($number >= $first && $number <= $last) {
                return $part;
            }
        }

        return null;
    }

    public static function isValid(int $number): bool
    {
        return $number >= self::FIRST && $number <= self::LAST;
    }

    /**
     * Paragraph numbers in a free-text reference: "CIC 27", "CIC 27-30", "CIC 27, 1700–1715".
     *
     * @return array<int, int> sorted, unique, valid paragraph numbers
     */
    public static function parse(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        preg_match_all('/(\d{1,4})(?:\s*[-–—]\s*(\d{1,4}))?/u', $text, $matches, PREG_SET_ORDER);

        $numbers = [];

        foreach ($matches as $match) {
            $start = (int) $match[1];
            // An empty or missing second group leaves a single number (end < start is reset below).
            $end = isset($match[2]) ? (int) $match[2] : $start;

            if ($end < $start || $end - $start > self::MAX_RANGE) {
                $end = $start;
            }

            foreach (range($start, $end) as $number) {
                if (self::isValid($number)) {
                    $numbers[$number] = $number;
                }
            }
        }

        ksort($numbers);

        return array_values($numbers);
    }

    /**
     * Link to the paragraph in the official Catechism on vatican.va (by part).
     */
    public static function officialUrl(string $locale): string
    {
        return $locale === 'es'
            ? 'https://www.vatican.va/archive/catechism_sp/index_sp.html'
            : 'https://www.vatican.va/archive/ENG0015/_INDEX.HTM';
    }
}
