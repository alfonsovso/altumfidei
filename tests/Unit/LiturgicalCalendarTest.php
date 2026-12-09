<?php

use App\Enums\LiturgicalSeason;
use App\Support\CatechismParagraphs;
use App\Support\LiturgicalCalendar;
use Illuminate\Support\Carbon;

test('easter sunday is computed for known years', function (int $year, string $easter) {
    expect(LiturgicalCalendar::easter($year)->toDateString())->toBe($easter);
})->with([
    [2024, '2024-03-31'],
    [2025, '2025-04-20'],
    [2026, '2026-04-05'],
    [2027, '2027-03-28'],
    [2038, '2038-04-25'],
]);

test('advent and the baptism of the lord fall on the right sundays', function () {
    expect(LiturgicalCalendar::firstSundayOfAdvent(2026)->toDateString())->toBe('2026-11-29')
        ->and(LiturgicalCalendar::firstSundayOfAdvent(2022)->toDateString())->toBe('2022-11-27')
        ->and(LiturgicalCalendar::baptismOfTheLord(2027)->toDateString())->toBe('2027-01-10');
});

test('every date belongs to the right liturgical season', function (string $date, LiturgicalSeason $season) {
    expect(LiturgicalCalendar::seasonOn(Carbon::parse($date)))->toBe($season);
})->with([
    ['2026-12-07', LiturgicalSeason::Advent],
    ['2026-12-25', LiturgicalSeason::Christmas],
    ['2027-01-05', LiturgicalSeason::Christmas],
    ['2027-01-10', LiturgicalSeason::Christmas],
    ['2027-01-11', LiturgicalSeason::Ordinary],
    ['2026-02-18', LiturgicalSeason::Lent],
    ['2026-04-02', LiturgicalSeason::Triduum],
    ['2026-04-05', LiturgicalSeason::Easter],
    ['2026-05-24', LiturgicalSeason::Easter],
    ['2026-05-25', LiturgicalSeason::Ordinary],
]);

test('upcoming celebrations spill into the next year', function () {
    $upcoming = LiturgicalCalendar::upcoming(Carbon::parse('2026-12-20'), 3);

    expect(array_column($upcoming, 'key'))->toBe(['christmas', 'holy_family', 'mary_mother_of_god'])
        ->and($upcoming[1]['date']->toDateString())->toBe('2026-12-27')
        ->and($upcoming[2]['date']->toDateString())->toBe('2027-01-01');
});

test('catechism references are parsed into sorted unique paragraph numbers', function () {
    expect(CatechismParagraphs::parse('CIC 27'))->toBe([27])
        ->and(CatechismParagraphs::parse('1700-1703, 27, 27'))->toBe([27, 1700, 1701, 1702, 1703])
        ->and(CatechismParagraphs::parse('27–29'))->toBe([27, 28, 29])
        ->and(CatechismParagraphs::parse('9999, 0'))->toBe([])
        ->and(CatechismParagraphs::parse(null))->toBe([])
        ->and(CatechismParagraphs::partOf(27))->toBe('creed')
        ->and(CatechismParagraphs::partOf(2759))->toBe('prayer');
});

test('the sunday and weekday cycles follow the liturgical year', function (string $date, int $year, string $sunday, string $weekday) {
    $day = LiturgicalCalendar::day(Carbon::parse($date));

    expect($day->liturgicalYear)->toBe($year)
        ->and($day->sundayCycle)->toBe($sunday)
        ->and($day->weekdayCycle)->toBe($weekday);
})->with([
    ['2026-11-28', 2026, 'A', 'II'],
    ['2026-11-29', 2027, 'B', 'I'],
    ['2027-06-01', 2027, 'B', 'I'],
    ['2027-11-28', 2028, 'C', 'II'],
]);

test('every day knows its week, celebration and color', function (string $date, ?int $week, ?string $celebration, string $color) {
    $day = LiturgicalCalendar::day(Carbon::parse($date));

    expect($day->week)->toBe($week)
        ->and($day->celebration)->toBe($celebration)
        ->and($day->colorKey)->toBe($color);
})->with([
    'first sunday of advent' => ['2026-11-29', 1, 'advent', 'violet'],
    'advent weekday' => ['2026-12-07', 2, null, 'violet'],
    'gaudete' => ['2026-12-13', 3, null, 'rose'],
    'immaculate conception' => ['2026-12-08', 2, 'immaculate_conception', 'white'],
    'holy family' => ['2026-12-27', null, 'holy_family', 'white'],
    'after ash wednesday' => ['2027-02-12', 0, null, 'violet'],
    'laetare' => ['2027-03-07', 4, null, 'rose'],
    'palm sunday' => ['2027-03-21', 6, 'palm_sunday', 'red'],
    'good friday' => ['2027-03-26', null, 'good_friday', 'red'],
    'easter octave' => ['2027-03-30', 1, null, 'white'],
    'pentecost' => ['2027-05-16', 8, 'pentecost', 'red'],
    'second sunday in ordinary time' => ['2027-01-17', 2, null, 'green'],
    'christ the king' => ['2027-11-21', 34, 'christ_the_king', 'white'],
    'ordinary time after pentecost' => ['2027-05-17', 7, null, 'green'],
]);

test('a month grid starts on monday and the year strip covers the whole year', function () {
    $weeks = LiturgicalCalendar::month(2027, 2);

    expect($weeks[0][0]->date->toDateString())->toBe('2027-02-01')
        ->and(collect($weeks)->flatten()->count() % 7)->toBe(0);

    $segments = LiturgicalCalendar::yearSegments(2027);

    expect($segments[0]['season'])->toBe(LiturgicalSeason::Advent)
        ->and($segments[0]['start']->toDateString())->toBe('2026-11-29')
        ->and(end($segments)['end']->toDateString())->toBe('2027-11-27')
        ->and(round(array_sum(array_column($segments, 'percent'))))->toEqual(100.0)
        ->and(array_map(fn ($s) => $s['season'], $segments))->toBe([
            LiturgicalSeason::Advent, LiturgicalSeason::Christmas, LiturgicalSeason::Ordinary,
            LiturgicalSeason::Lent, LiturgicalSeason::Triduum, LiturgicalSeason::Easter, LiturgicalSeason::Ordinary,
        ]);
});
