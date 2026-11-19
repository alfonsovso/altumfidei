<?php

use App\Filament\Resources\Saints\Pages\CreateSaint;
use App\Filament\Resources\Saints\SaintResource;
use App\Filament\Resources\Topics\Pages\EditTopic;
use App\Models\Saint;
use App\Models\Topic;
use App\Support\Roles;
use Database\Seeders\FormationSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed([FormationSeeder::class, SiteContentSeeder::class]);
    $this->withSession(['locale' => 'es']);
});

test('saints are locked until one of their topics is read', function () {
    $this->get(route('saints.index'))
        ->assertOk()
        ->assertSee('Santo por descubrir')
        ->assertDontSee('San Agustín de Hipona')
        ->assertSee('San Francisco de Asís'); // no linked topics: always visible

    $this->get(route('topics.show', 'existe-dios-fe-y-razon'))->assertOk();

    $this->get(route('saints.index'))->assertSee('San Agustín de Hipona');
});

test('a locked saint page hides the biography and points to the topics that reveal it', function () {
    $this->get(route('saints.show', 'san-agustin'))
        ->assertOk()
        ->assertDontSee('Tagaste')
        ->assertSee('¿Existe Dios? Fe y razón');
});

test('an unlocked saint page shows biography, feast and quote', function () {
    $this->get(route('topics.show', 'existe-dios-fe-y-razon'));

    $this->get(route('saints.show', 'san-agustin'))
        ->assertOk()
        ->assertSee('Tagaste')
        ->assertSee('28 de agosto')
        ->assertSee('Obispo y Doctor de la Iglesia');
});

test('signed-in readers keep their progress in the database', function () {
    $customer = userWithRole(Roles::CUSTOMER);

    $this->actingAs($customer)->get(route('topics.show', 'el-kerigma'));

    expect(DB::table('topic_reads')->where('user_id', $customer->id)->count())->toBe(1);

    $this->actingAs($customer)->get(route('saints.index'))
        ->assertSee('Santa Teresa de Calcuta')
        ->assertSee('2 de 4 santos descubiertos');
});

test('the team sees the whole gallery unlocked', function () {
    $this->actingAs(userWithRole(Roles::ADMIN))
        ->get(route('saints.index'))
        ->assertSee('San Agustín de Hipona')
        ->assertSee('San Juan Pablo II')
        ->assertDontSee('Santo por descubrir');
});

test('unpublished saints are hidden', function () {
    $saint = Saint::factory()->create(['is_published' => false]);

    $this->get(route('saints.show', $saint))->assertNotFound();
    $this->get(route('saints.index'))->assertDontSee($saint->translate('name'));
});

test('a topic page lists its sources and the saints it reveals', function () {
    $this->get(route('topics.show', 'existe-dios-fe-y-razon'))
        ->assertOk()
        ->assertSee('Fuentes')
        ->assertSee('Catecismo de la Iglesia Católica, nn. 27–49')
        ->assertSee('Este tema revela a')
        ->assertSee('San Agustín de Hipona');
});

test('miracles, testimonies and words of the pope are linked to topics', function () {
    $this->get(route('topics.show', 'el-kerigma'))
        ->assertSee('Palabras del Papa')
        ->assertSee('El encuentro con una Persona')
        ->assertSee('Testimonio');

    $this->get(route('topics.show', 'milagros-y-apariciones'))->assertSee('Milagro eucarístico de Lanciano');
});

test('the gallery and texts exist in english', function () {
    $this->withSession(['locale' => 'en'])
        ->get(route('saints.index'))
        ->assertSee('The saints')
        ->assertSee('Saint to be discovered');
});

test('saints can be created from filament and linked to topics', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
    $topic = Topic::query()->where('slug', 'la-encarnacion')->firstOrFail();

    $this->get(SaintResource::getUrl('index'))->assertOk();

    Livewire::test(CreateSaint::class)
        ->fillForm([
            'slug' => 'santa-monica',
            'name' => ['es' => 'Santa Mónica', 'en' => 'Saint Monica'],
            'feast_day' => '27 de agosto',
            'topics' => [$topic->id],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $saint = Saint::query()->where('slug', 'santa-monica')->firstOrFail();

    expect($saint->topics->pluck('id')->all())->toBe([$topic->id]);
});

test('topic sources are editable from filament', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
    $topic = Topic::query()->where('slug', 'la-encarnacion')->firstOrFail();

    Livewire::test(EditTopic::class, ['record' => $topic->getRouteKey()])
        ->fillForm(['sources' => [
            ['title' => 'Jesús de Nazaret', 'author' => 'Benedicto XVI', 'url' => null, 'note' => ['es' => 'Tomo I', 'en' => 'Volume I']],
        ]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($topic->refresh()->sources[0]['author'])->toBe('Benedicto XVI');

    $this->get(route('topics.show', $topic))->assertSee('Jesús de Nazaret')->assertSee('Tomo I');
});
