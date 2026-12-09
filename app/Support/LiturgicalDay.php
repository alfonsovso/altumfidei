<?php

namespace App\Support;

use App\Enums\LiturgicalSeason;
use Illuminate\Support\Carbon;

/**
 * Everything the calendar knows about one day: season, week, Sunday and weekday cycles,
 * the celebration (if any) and the liturgical color.
 */
final readonly class LiturgicalDay
{
    /** Colors, as used on vestments. */
    public const HEX = [
        'violet' => '#5B3A7A',
        'rose' => '#C47A93',
        'white' => '#E9DFC4',
        'green' => '#3F6E5E',
        'red' => '#9E2B30',
    ];

    public function __construct(
        public Carbon $date,
        public LiturgicalSeason $season,
        public ?int $week,
        public ?string $celebration,
        public ?string $rank,
        public string $colorKey,
        public string $sundayCycle,
        public string $weekdayCycle,
        public int $liturgicalYear,
    ) {}

    public function isSunday(): bool
    {
        return $this->date->isSunday();
    }

    public function hex(): string
    {
        return self::HEX[$this->colorKey] ?? self::HEX['green'];
    }

    public function colorName(): string
    {
        return ui('calendar.colors.'.$this->colorKey);
    }

    public function rankLabel(): ?string
    {
        return $this->rank ? ui('calendar.ranks.'.$this->rank) : null;
    }

    public function celebrationLabel(): ?string
    {
        return $this->celebration ? ui('calendar.celebrations.'.$this->celebration) : null;
    }

    /**
     * The name of the day in the liturgy: "III Domingo de Adviento", "Martes de la II semana de Pascua"…
     */
    public function label(): string
    {
        if ($this->celebration) {
            return (string) $this->celebrationLabel();
        }

        return $this->ordinaryLabel();
    }

    /**
     * The name of the day ignoring any celebration that falls on it.
     */
    public function ordinaryLabel(): string
    {
        $weekday = mb_convert_case($this->date->isoFormat('dddd'), MB_CASE_TITLE);
        $of = ui('calendar.day.of.'.$this->season->value);
        $week = (int) $this->week;
        $params = ['weekday' => $weekday, 'of' => $of, 'roman' => roman(max($week, 1)), 'ordinal' => self::ordinal(max($week, 1)), 'season' => $this->season->label()];

        return match (true) {
            $this->season === LiturgicalSeason::Christmas || $this->season === LiturgicalSeason::Triduum => ui('calendar.day.in_season', $params),
            $this->season === LiturgicalSeason::Lent && $week === 0 => ui('calendar.day.after_ash', $params),
            $this->season === LiturgicalSeason::Lent && $week === 6 => ui('calendar.day.holy_week', $params),
            $this->season === LiturgicalSeason::Easter && $week === 1 && ! $this->isSunday() => ui('calendar.day.easter_octave', $params),
            $this->isSunday() => ui('calendar.day.sunday', $params),
            default => ui('calendar.day.weekday', $params),
        };
    }

    public function cycleLabel(): string
    {
        return ui('calendar.cycles', ['sunday' => $this->sundayCycle, 'weekday' => $this->weekdayCycle]);
    }

    private static function ordinal(int $number): string
    {
        if (app()->getLocale() !== 'en') {
            return $number.'.º';
        }

        $suffix = match (true) {
            in_array($number % 100, [11, 12, 13], true) => 'th',
            $number % 10 === 1 => 'st',
            $number % 10 === 2 => 'nd',
            $number % 10 === 3 => 'rd',
            default => 'th',
        };

        return $number.$suffix;
    }
}
