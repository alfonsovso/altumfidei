<?php

namespace App\Support;

use App\Enums\LiturgicalSeason;
use Illuminate\Support\Carbon;

/**
 * General Roman Calendar: liturgical seasons and the main movable and fixed celebrations.
 *
 * Follows the universal calendar (Epiphany on 6 January, Ascension on Thursday).
 */
final class LiturgicalCalendar
{
    /**
     * Easter Sunday (anonymous Gregorian algorithm).
     */
    public static function easter(int $year): Carbon
    {
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::create($year, $month, $day)->startOfDay();
    }

    /**
     * The fourth Sunday before Christmas.
     */
    public static function firstSundayOfAdvent(int $year): Carbon
    {
        $christmas = Carbon::create($year, 12, 25)->startOfDay();
        $weekday = $christmas->dayOfWeek === 0 ? 7 : $christmas->dayOfWeek;

        return $christmas->subDays($weekday + 21);
    }

    /**
     * The Sunday after 6 January; it closes the Christmas season.
     */
    public static function baptismOfTheLord(int $year): Carbon
    {
        $epiphany = Carbon::create($year, 1, 6)->startOfDay();

        return $epiphany->addDays(7 - $epiphany->dayOfWeek);
    }

    public static function seasonOn(Carbon $date): LiturgicalSeason
    {
        return self::seasonWithRange($date)['season'];
    }

    /**
     * The season of a date with its first and last day.
     *
     * @return array{season: LiturgicalSeason, start: Carbon, end: Carbon}
     */
    public static function seasonWithRange(Carbon $date): array
    {
        $date = $date->copy()->startOfDay();
        $year = $date->year;

        $advent = self::firstSundayOfAdvent($year);
        $christmas = Carbon::create($year, 12, 25)->startOfDay();
        $baptism = self::baptismOfTheLord($year);
        $easter = self::easter($year);
        $ash = $easter->copy()->subDays(46);
        $holyThursday = $easter->copy()->subDays(3);
        $pentecost = $easter->copy()->addDays(49);

        return match (true) {
            $date->gte($christmas) => ['season' => LiturgicalSeason::Christmas, 'start' => $christmas, 'end' => self::baptismOfTheLord($year + 1)],
            $date->gte($advent) => ['season' => LiturgicalSeason::Advent, 'start' => $advent, 'end' => $christmas->copy()->subDay()],
            $date->lte($baptism) => ['season' => LiturgicalSeason::Christmas, 'start' => Carbon::create($year - 1, 12, 25)->startOfDay(), 'end' => $baptism],
            $date->lt($ash) => ['season' => LiturgicalSeason::Ordinary, 'start' => $baptism->copy()->addDay(), 'end' => $ash->copy()->subDay()],
            $date->lt($holyThursday) => ['season' => LiturgicalSeason::Lent, 'start' => $ash, 'end' => $holyThursday->copy()->subDay()],
            $date->lt($easter) => ['season' => LiturgicalSeason::Triduum, 'start' => $holyThursday, 'end' => $easter->copy()->subDay()],
            $date->lte($pentecost) => ['season' => LiturgicalSeason::Easter, 'start' => $easter, 'end' => $pentecost],
            default => ['season' => LiturgicalSeason::Ordinary, 'start' => $pentecost->copy()->addDay(), 'end' => $advent->copy()->subDay()],
        };
    }

    /**
     * Main celebrations of a year, sorted by date. Keys are translated in site.calendar.celebrations.
     *
     * @return array<int, array{key: string, date: Carbon}>
     */
    public static function celebrations(int $year): array
    {
        $easter = self::easter($year);
        $advent = self::firstSundayOfAdvent($year);
        $fixed = fn (int $month, int $day): Carbon => Carbon::create($year, $month, $day)->startOfDay();

        $items = [
            'mary_mother_of_god' => $fixed(1, 1),
            'epiphany' => $fixed(1, 6),
            'baptism' => self::baptismOfTheLord($year),
            'presentation' => $fixed(2, 2),
            'ash_wednesday' => $easter->copy()->subDays(46),
            'saint_joseph' => $fixed(3, 19),
            'annunciation' => $fixed(3, 25),
            'palm_sunday' => $easter->copy()->subDays(7),
            'holy_thursday' => $easter->copy()->subDays(3),
            'good_friday' => $easter->copy()->subDays(2),
            'holy_saturday' => $easter->copy()->subDay(),
            'easter' => $easter,
            'divine_mercy' => $easter->copy()->addDays(7),
            'ascension' => $easter->copy()->addDays(39),
            'pentecost' => $easter->copy()->addDays(49),
            'trinity' => $easter->copy()->addDays(56),
            'corpus_christi' => $easter->copy()->addDays(60),
            'sacred_heart' => $easter->copy()->addDays(68),
            'peter_and_paul' => $fixed(6, 29),
            'transfiguration' => $fixed(8, 6),
            'assumption' => $fixed(8, 15),
            'holy_cross' => $fixed(9, 14),
            'all_saints' => $fixed(11, 1),
            'all_souls' => $fixed(11, 2),
            'christ_the_king' => $advent->copy()->subDays(7),
            'advent' => $advent,
            'immaculate_conception' => $fixed(12, 8),
            'christmas' => $fixed(12, 25),
            // The Sunday within the octave of Christmas, or 30 December when Christmas is a Sunday.
            'holy_family' => $fixed(12, 25)->isSunday() ? $fixed(12, 30) : $fixed(12, 25)->next(Carbon::SUNDAY),
        ];

        $list = [];
        foreach ($items as $key => $date) {
            $list[] = ['key' => $key, 'date' => $date];
        }

        usort($list, fn (array $a, array $b): int => $a['date'] <=> $b['date']);

        return $list;
    }

    /** Ranks shown next to the celebrations. */
    private const SOLEMNITIES = [
        'mary_mother_of_god', 'epiphany', 'saint_joseph', 'annunciation', 'easter', 'ascension', 'pentecost',
        'trinity', 'corpus_christi', 'sacred_heart', 'peter_and_paul', 'assumption', 'all_saints',
        'christ_the_king', 'immaculate_conception', 'christmas',
    ];

    private const FEASTS = ['baptism', 'presentation', 'divine_mercy', 'transfiguration', 'holy_cross', 'holy_family'];

    /** Celebrations with their own color; the rest of the solemnities and feasts are white. */
    private const COLORS = [
        'palm_sunday' => 'red',
        'good_friday' => 'red',
        'pentecost' => 'red',
        'peter_and_paul' => 'red',
        'holy_cross' => 'red',
        'ash_wednesday' => 'violet',
        'holy_saturday' => 'violet',
        'all_souls' => 'violet',
        'advent' => 'violet',
        'holy_thursday' => 'white',
    ];

    /**
     * The liturgical year a date belongs to, named after the civil year in which it ends
     * (the year that starts on the first Sunday of Advent 2026 is "2027").
     */
    public static function liturgicalYear(Carbon $date): int
    {
        $date = $date->copy()->startOfDay();

        return $date->gte(self::firstSundayOfAdvent($date->year)) ? $date->year + 1 : $date->year;
    }

    /**
     * Sunday cycle: A, B or C.
     */
    public static function sundayCycle(int $liturgicalYear): string
    {
        return ['C', 'A', 'B'][$liturgicalYear % 3];
    }

    /**
     * Weekday cycle of the first reading in Ordinary Time: I (odd years) or II (even years).
     */
    public static function weekdayCycle(int $liturgicalYear): string
    {
        return $liturgicalYear % 2 === 1 ? 'I' : 'II';
    }

    public static function day(Carbon $date): LiturgicalDay
    {
        $date = Carbon::instance($date)->startOfDay();
        $year = $date->year;
        $season = self::seasonOn($date);
        $liturgicalYear = self::liturgicalYear($date);

        $celebration = null;
        foreach (self::celebrations($year) as $item) {
            if ($item['date']->isSameDay($date)) {
                $celebration = $item['key'];
                break;
            }
        }

        $week = self::weekOf($date, $season);

        $rank = match (true) {
            $celebration !== null && in_array($celebration, self::SOLEMNITIES, true) => 'solemnity',
            $celebration !== null && in_array($celebration, self::FEASTS, true) => 'feast',
            $celebration === null && $date->isSunday() => 'sunday',
            default => null,
        };

        $easter = self::easter($year);
        $gaudete = self::firstSundayOfAdvent($year)->addDays(14);
        $laetare = $easter->copy()->subDays(21);

        $color = match (true) {
            $celebration !== null && isset(self::COLORS[$celebration]) => self::COLORS[$celebration],
            $celebration !== null && $rank !== null => 'white',
            $date->isSameDay($gaudete) || $date->isSameDay($laetare) => 'rose',
            default => $season->colorKey(),
        };

        return new LiturgicalDay(
            date: $date,
            season: $season,
            week: $week,
            celebration: $celebration,
            rank: $rank,
            colorKey: $color,
            sundayCycle: self::sundayCycle($liturgicalYear),
            weekdayCycle: self::weekdayCycle($liturgicalYear),
            liturgicalYear: $liturgicalYear,
        );
    }

    /**
     * Week of the season (Advent 1-4, Lent 0 for the days after Ash Wednesday and 1-6 with Holy
     * Week as 6, Easter 1-8, Ordinary Time 1-34). Christmas and the Triduum have no weeks.
     */
    public static function weekOf(Carbon $date, ?LiturgicalSeason $season = null): ?int
    {
        $date = $date->copy()->startOfDay();
        $season ??= self::seasonOn($date);
        $year = $date->year;
        $days = fn (Carbon $from): int => (int) $from->diffInDays($date);

        return match ($season) {
            LiturgicalSeason::Advent => intdiv($days(self::firstSundayOfAdvent($year)), 7) + 1,
            LiturgicalSeason::Lent => $date->lt(self::easter($year)->subDays(42))
                ? 0
                : intdiv($days(self::easter($year)->subDays(42)), 7) + 1,
            LiturgicalSeason::Easter => intdiv($days(self::easter($year)), 7) + 1,
            LiturgicalSeason::Ordinary => $date->lt(self::easter($year))
                ? intdiv($days(self::baptismOfTheLord($year)), 7) + 1
                : 34 - intdiv((int) $date->diffInDays(self::firstSundayOfAdvent($year)->subDay()), 7),
            default => null,
        };
    }

    /**
     * Weeks (Monday to Sunday) covering a month, with every day described.
     *
     * @return array<int, array<int, LiturgicalDay>>
     */
    public static function month(int $year, int $month): array
    {
        $first = Carbon::create($year, $month, 1)->startOfDay();
        $start = $first->copy()->startOfWeek(Carbon::MONDAY);
        $end = $first->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY)->startOfDay();

        $weeks = [];
        $week = [];
        for ($day = $start->copy(); $day->lte($end); $day = $day->copy()->addDay()) {
            $week[] = self::day($day);
            if (count($week) === 7) {
                $weeks[] = $week;
                $week = [];
            }
        }

        return $weeks;
    }

    /**
     * The seasons of a liturgical year, from the first Sunday of Advent to the Saturday before
     * the next one, with the share of the year each takes (for a strip chart).
     *
     * @return array<int, array{season: LiturgicalSeason, start: Carbon, end: Carbon, percent: float}>
     */
    public static function yearSegments(int $liturgicalYear): array
    {
        $start = self::firstSundayOfAdvent($liturgicalYear - 1);
        $end = self::firstSundayOfAdvent($liturgicalYear)->subDay();
        $total = (int) $start->diffInDays($end) + 1;

        $segments = [];
        for ($day = $start->copy(); $day->lte($end);) {
            $range = self::seasonWithRange($day);
            $segmentEnd = $range['end']->gt($end) ? $end->copy() : $range['end']->copy();
            $length = (int) $day->diffInDays($segmentEnd) + 1;
            $segments[] = [
                'season' => $range['season'],
                'start' => $day->copy(),
                'end' => $segmentEnd,
                'percent' => round($length / $total * 100, 2),
            ];
            $day = $segmentEnd->copy()->addDay();
        }

        return $segments;
    }

    /**
     * Celebrations from the given date onwards (spilling into next year if needed).
     *
     * @return array<int, array{key: string, date: Carbon}>
     */
    public static function upcoming(Carbon $from, int $limit = 6): array
    {
        $from = $from->copy()->startOfDay();

        $items = array_filter(
            [...self::celebrations($from->year), ...self::celebrations($from->year + 1)],
            fn (array $item): bool => $item['date']->gte($from),
        );

        return array_slice(array_values($items), 0, $limit);
    }
}
