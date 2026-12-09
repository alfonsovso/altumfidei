<?php

use App\Filament\Resources\Comments\CommentResource;
use App\Filament\Resources\ConscienceQuestions\ConscienceQuestionResource;
use App\Filament\Resources\GlossaryTerms\GlossaryTermResource;
use App\Filament\Resources\LearningResources\LearningResourceResource;
use App\Filament\Resources\Prayers\PrayerResource;
use App\Filament\Resources\Questions\QuestionResource;
use App\Filament\Resources\Reflections\Pages\CreateReflection;
use App\Filament\Resources\Reflections\ReflectionResource;
use App\Models\Comment;
use App\Models\Reflection;
use App\Models\Saint;
use App\Models\Topic;
use App\Support\Roles;
use Database\Seeders\FormationSeeder;
use Database\Seeders\SiteContentSeeder;
use Database\Seeders\StudySeeder;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed([FormationSeeder::class, SiteContentSeeder::class, StudySeeder::class]);
    $this->withSession(['locale' => 'es']);
});

afterEach(function () {
    Carbon::setTestNow();
});

test('every new public page renders', function (string $route, string $text) {
    $this->get(route($route))->assertOk()->assertSee($text);
})->with([
    ['about', 'Mi camino de fe'],
    ['journal.index', 'Diario de fe'],
    ['library.index', 'Biblioteca'],
    ['questions.index', '¿Los católicos adoran a María y a los santos?'],
    ['glossary.index', 'Transubstanciación'],
    ['prayers.index', 'Padre nuestro'],
    ['resources.index', 'Catecismo de la Iglesia Católica'],
    ['examination.index', 'Santificarás las fiestas'],
    ['calendar.index', 'Calendario litúrgico'],
    ['catechism.index', 'La profesión de la fe'],
    ['search', 'Buscar'],
]);

test('a prayer shows its latin text next to the translation', function () {
    $this->get(route('prayers.show', 'padre-nuestro'))
        ->assertOk()
        ->assertSee('Pater noster, qui es in caelis')
        ->assertSee('santificado sea tu Nombre');

    $this->withSession(['locale' => 'en'])
        ->get(route('prayers.show', 'padre-nuestro'))
        ->assertSee('hallowed be thy name');
});

test('private notes are hidden from readers and shown to the panel team', function () {
    $public = Reflection::factory()->create(['title' => ['es' => 'Reflexión pública', 'en' => 'Public']]);
    $private = Reflection::query()->where('slug', 'ejemplo-el-deseo-de-dios')->firstOrFail();

    expect($private->is_published)->toBeFalse();

    $this->get(route('journal.index'))->assertSee('Reflexión pública')->assertDontSee('Ejemplo: el deseo de Dios');
    $this->get(route('journal.show', $private))->assertNotFound();
    $this->get(route('journal.show', $public))->assertOk();

    $this->actingAs(userWithRole(Roles::ADMIN))
        ->get(route('journal.show', $private))
        ->assertOk()
        ->assertSee('Solo tú puedes ver esta nota');

    $this->actingAs(userWithRole(Roles::CUSTOMER))
        ->get(route('journal.show', $private))
        ->assertNotFound();
});

test('publishing a reflection stamps its publication date', function () {
    $reflection = Reflection::factory()->private()->create();
    expect($reflection->published_at)->toBeNull();

    $reflection->update(['is_published' => true]);

    expect($reflection->refresh()->published_at)->not->toBeNull();
});

test('catechism references are normalised and indexed', function () {
    $reflection = Reflection::factory()->create(['catechism_refs' => ['1700-1702', '27', 27], 'title' => ['es' => 'Sobre la dignidad', 'en' => 'On dignity']]);

    expect($reflection->refresh()->catechismNumbers())->toBe([27, 1700, 1701, 1702])
        ->and(Reflection::query()->referencingParagraph(1701)->pluck('id')->all())->toBe([$reflection->id]);

    $this->get(route('catechism.show', 1701))->assertOk()->assertSee('Sobre la dignidad');
    $this->get(route('journal.index', ['cic' => 1701]))->assertSee('Sobre la dignidad');

    // Knowledge nodes are indexed by their free-text reference ("CIC 27").
    $this->get(route('catechism.show', 27))->assertOk()->assertSee('El deseo de Dios');
    $this->get(route('catechism.show', 9999))->assertNotFound();
});

test('readers can comment and comments wait for moderation', function () {
    $reflection = Reflection::factory()->create();
    $customer = userWithRole(Roles::CUSTOMER);
    $url = route('community.comment', ['reflection', $reflection->id]);

    $this->post($url, ['body' => 'Hola'])->assertRedirect(route('login'));

    $this->actingAs($customer)
        ->post($url, ['body' => 'Gracias por compartirlo.'])
        ->assertRedirect(route('journal.show', $reflection).'#community');

    $comment = Comment::query()->sole();
    expect($comment->is_approved)->toBeFalse()
        ->and($comment->commentable->is($reflection))->toBeTrue();

    $this->get(route('journal.show', $reflection))->assertDontSee('Gracias por compartirlo.');

    $comment->update(['is_approved' => true]);

    $this->get(route('journal.show', $reflection))->assertSee('Gracias por compartirlo.');
});

test('private notes cannot be commented', function () {
    $reflection = Reflection::factory()->private()->create();

    $this->actingAs(userWithRole(Roles::CUSTOMER))
        ->post(route('community.comment', ['reflection', $reflection->id]), ['body' => 'Comentario'])
        ->assertNotFound();
});

test('search ignores accents and case and offers catechism paragraphs', function () {
    $this->get(route('search', ['q' => 'EUCARISTIA']))
        ->assertOk()
        ->assertSee('Eucaristía')
        ->assertSee('¿Jesús está realmente presente en la Eucaristía o es un símbolo?');

    $this->get(route('search', ['q' => 'CIC 27']))->assertSee(route('catechism.show', 27), escape: false);
    $this->get(route('search', ['q' => 'a']))->assertSee('Escribe al menos dos letras.');
    $this->get(route('search', ['q' => 'ejemplo-el-deseo']))->assertDontSee('Ejemplo: el deseo de Dios');
});

test('search does not reveal locked saints', function () {
    $topic = Topic::query()->where('slug', 'la-revelacion')->firstOrFail();
    $saint = Saint::factory()->create(['name' => ['es' => 'Santa Prudenciana de Prueba', 'en' => 'Saint Test']]);
    $saint->topics()->attach($topic);

    $this->get(route('search', ['q' => 'prudenciana']))->assertDontSee('Santa Prudenciana de Prueba');

    $this->get(route('topics.show', $topic));

    $this->get(route('search', ['q' => 'prudenciana']))->assertSee('Santa Prudenciana de Prueba');
});

test('the home page shows the liturgical season and the next feast of the gallery', function () {
    Carbon::setTestNow('2026-08-20 10:00:00');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Hoy en la Iglesia')
        ->assertSee('Tiempo ordinario')
        ->assertSee('Exaltación de la Santa Cruz')
        ->assertSee('Próxima fiesta en la galería');
});

test('the calendar celebrates the saint of the day', function () {
    Carbon::setTestNow('2026-10-04 10:00:00');

    $this->get(route('calendar.index'))
        ->assertOk()
        ->assertSee('Hoy celebramos a')
        ->assertSee('San Francisco de Asís');
});

test('super-admin can open every study resource', function (string $resource) {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN))
        ->get($resource::getUrl('index'))
        ->assertOk();

    $this->get($resource::getUrl('create'))->assertOk();
})->with([
    ReflectionResource::class,
    QuestionResource::class,
    GlossaryTermResource::class,
    PrayerResource::class,
    LearningResourceResource::class,
    ConscienceQuestionResource::class,
    CommentResource::class,
]);

test('a reflection can be created from the panel with catechism references', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    Livewire::test(CreateReflection::class)
        ->fillForm([
            'slug' => 'mi-primera-reflexion',
            'title' => ['es' => 'Mi primera reflexión', 'en' => 'My first reflection'],
            'catechism_refs' => ['27', '30-31'],
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $reflection = Reflection::query()->where('slug', 'mi-primera-reflexion')->firstOrFail();

    expect($reflection->catechismNumbers())->toBe([27, 30, 31])
        ->and($reflection->published_at)->not->toBeNull();
});

test('the user role can manage study content but not delete it', function () {
    $user = userWithRole(Roles::USER);

    expect($user->can('create', Reflection::class))->toBeTrue()
        ->and($user->can('delete', Reflection::factory()->create()))->toBeFalse();
});
