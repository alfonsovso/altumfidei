<?php

use App\Support\LiturgicalCalendar;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->seed(SiteContentSeeder::class);
    $this->withSession(['locale' => 'es']);
});

afterEach(function () {
    Carbon::setTestNow();
});

test('the devotion pages render', function (string $route, string $text) {
    $this->get(route($route))->assertOk()->assertSee($text);
})->with([
    ['prayer.rosary', 'Misterios gozosos'],
    ['prayer.cross', 'Persignarse'],
    ['prayer.mass', 'Liturgia eucarística'],
    ['prayer.index', 'Rosario virtual'],
]);

test('the devotion pages render in english', function (string $route, string $text) {
    $this->withSession(['locale' => 'en'])->get(route($route))->assertOk()->assertSee($text);
})->with([
    ['prayer.rosary', 'Joyful Mysteries'],
    ['prayer.cross', 'Eastern rite'],
    ['prayer.mass', 'Liturgy of the Eucharist'],
]);

test('the devotions content exists in spanish and english', function () {
    $es = array_keys(Arr::dot(require lang_path('es/devotions.php')));
    $en = array_keys(Arr::dot(require lang_path('en/devotions.php')));

    expect($es)->toEqualCanonicalizing($en);
});

test('the rosary offers the mysteries of the day', function (string $date, string $set) {
    Carbon::setTestNow(Carbon::parse($date));

    $this->get(route('prayer.rosary'))->assertOk()->assertViewHas('todaySet', $set);
})->with([
    ['2026-12-07', 'joyful'],    // Monday
    ['2026-12-08', 'sorrowful'], // Tuesday
    ['2026-12-09', 'glorious'],  // Wednesday
    ['2026-12-10', 'luminous'],  // Thursday
    ['2026-12-13', 'glorious'],  // Sunday
]);

test('the mass map starts from the liturgical day of today', function () {
    Carbon::setTestNow(Carbon::parse('2026-12-13')); // III Sunday of Advent (Gaudete)
    $day = LiturgicalCalendar::day(Carbon::today());

    $this->get(route('prayer.mass'))->assertOk()->assertViewHas('today', fn (array $today) => $today['type'] === ($day->rank ?? 'weekday')
        && $today['season'] === 'advent'
        && $today['color'] === $day->colorKey);
});

test('every step of the mass points to known people, places and objects', function () {
    $mass = require lang_path('es/devotions.php');
    $mass = $mass['mass'];

    foreach ($mass['steps'] as $step) {
        expect($mass['groups'])->toHaveKey($step['group'])
            ->and($mass['postures'])->toHaveKey($step['posture']);
        foreach ($step['who'] as $who) {
            expect($mass['people'])->toHaveKey($who);
        }
        foreach ($step['where'] as $where) {
            expect($mass['places'])->toHaveKey($where);
        }
        foreach ($step['objects'] as $object) {
            expect($mass['objects'])->toHaveKey($object);
        }
    }
});

test('the 3d rosary exported from blender is published', function () {
    expect(public_path('models/rosary.glb'))->toBeFile()
        ->and(base_path('scripts/blender/rosary.py'))->toBeFile();
});

test('the sign of the cross animation draws every point its steps name', function () {
    $script = file_get_contents(resource_path('js/cross.js'));
    $forms = (require lang_path('es/devotions.php'))['cross']['forms'];

    foreach ($forms as $form) {
        foreach ($form['steps'] as $step) {
            expect($script)->toMatch('/^\s+'.$step['point'].': \{ x:/m');
        }
    }
});

test('every place of the mass is on the plan of the church', function () {
    $view = file_get_contents(resource_path('views/site/prayer/mass.blade.php'));
    $places = (require lang_path('es/devotions.php'))['mass']['places'];

    foreach (array_keys($places) as $place) {
        expect(str_contains($view, "data-place=\"{$place}\"") || str_contains($view, "'{$place}' => '<"))->toBeTrue("Place {$place} is not drawn on the plan");
    }
});
