<?php

use App\Models\SiteSection;
use App\Models\UiText;
use App\Support\Locales;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Arr;

test('spanish and english are the supported locales', function () {
    expect(Locales::supported())->toBe(['es', 'en']);
});

test('every interface text exists in spanish and english', function () {
    $es = array_keys(Arr::dot(require lang_path('es/site.php')));
    $en = array_keys(Arr::dot(require lang_path('en/site.php')));

    expect($es)->toEqualCanonicalizing($en);
});

test('admin translations exist in both languages', function (string $file) {
    $es = array_keys(Arr::dot(require lang_path("es/{$file}.php")));
    $en = array_keys(Arr::dot(require lang_path("en/{$file}.php")));

    expect($es)->toEqualCanonicalizing($en);
})->with(['admin', 'nodes', 'auth']);

test('the starter kit strings are translated to spanish', function () {
    $translations = json_decode(file_get_contents(lang_path('es.json')), true);

    expect($translations)->toHaveKey('Log in')
        ->and($translations['Log in'])->toBe('Iniciar sesión');
});

test('the locale can be switched and persists in the session', function () {
    $this->get(route('locale.switch', 'en'))->assertRedirect();
    expect(session('locale'))->toBe('en');

    $this->get(route('home'))->assertSee('The path');

    $this->get(route('locale.switch', 'es'));
    $this->get(route('home'))->assertSee('La ruta');
});

test('unsupported locales are rejected', function () {
    $this->get(route('locale.switch', 'fr'))->assertNotFound();
});

test('ui texts fall back to the language files', function () {
    app()->setLocale('es');
    expect(ui('nav.route'))->toBe('La ruta');

    app()->setLocale('en');
    expect(ui('nav.route'))->toBe('The path');
});

test('ui texts edited in the database override the language files per locale', function () {
    UiText::query()->create(['key' => 'nav.route', 'group' => 'nav', 'value' => ['es' => 'El camino', 'en' => null]]);

    app()->setLocale('es');
    expect(ui('nav.route'))->toBe('El camino');

    app()->setLocale('en');
    expect(ui('nav.route'))->toBe('The path');
});

test('ui text overrides support replacements', function () {
    UiText::query()->create(['key' => 'dashboard.greeting', 'group' => 'dashboard', 'value' => ['es' => 'Hola, :name', 'en' => 'Hi, :name']]);

    app()->setLocale('es');
    expect(ui('dashboard.greeting', ['name' => 'Ana']))->toBe('Hola, Ana');
});

test('the ui text cache is refreshed when a text is updated', function () {
    $text = UiText::query()->create(['key' => 'nav.graph', 'group' => 'nav', 'value' => ['es' => 'Mapa', 'en' => 'Map']]);
    app()->setLocale('es');
    expect(ui('nav.graph'))->toBe('Mapa');

    $text->update(['value' => ['es' => 'Red', 'en' => 'Network']]);
    expect(ui('nav.graph'))->toBe('Red');
});

test('the seeder copies every interface text into the database in both languages', function () {
    $this->seed(SiteContentSeeder::class);

    $expected = count(Arr::dot(require lang_path('es/site.php')));

    expect(UiText::query()->count())->toBe($expected)
        ->and(UiText::query()->where('key', 'nav.route')->first()->value)->toBe(['es' => 'La ruta', 'en' => 'The path']);
});

test('every seeded site section has spanish and english texts', function () {
    $this->seed(SiteContentSeeder::class);

    SiteSection::query()->each(function (SiteSection $section) {
        foreach ($section->getTranslatableAttributes() as $attribute) {
            $value = $section->getAttribute($attribute);

            if (is_array($value)) {
                expect(array_keys($value))->toEqualCanonicalizing(['es', 'en']);
            }
        }
    });
});
