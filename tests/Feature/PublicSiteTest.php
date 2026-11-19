<?php

use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use App\Models\SiteSection;
use App\Models\Stage;
use App\Models\Topic;
use App\Models\UiText;
use Database\Seeders\FormationSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Support\Once;

beforeEach(function () {
    $this->seed([FormationSeeder::class, SiteContentSeeder::class]);
    $this->withSession(['locale' => 'es']);
});

test('the formation seeder creates the seven stages of the path in order', function () {
    $stages = Stage::query()->ordered()->get();

    expect($stages)->toHaveCount(7)
        ->and($stages->first()->slug)->toBe('primeras-preguntas')
        ->and($stages->last()->slug)->toBe('vida-y-mision')
        ->and(Topic::query()->count())->toBe(50);
});

test('the public site no longer shows the 0 to 100 scale', function () {
    foreach ([route('home'), route('stages.index'), route('stages.show', 'primeras-preguntas')] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertDontSee('0–15')
            ->assertDontSee('de 0 a 100')
            ->assertDontSee('De 0 a 100');
    }

    $this->get(route('stages.show', 'lo-que-creemos'))->assertSee('Etapa II');
});

test('the home page renders the editable sections and the stages', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Duc in altum')
        ->assertSee('Primeras preguntas')
        ->assertSee('Vida y misión');
});

test('home page sections can be edited and disabled', function () {
    SiteSection::query()->where('key', 'home.hero')->first()
        ->update(['title' => ['es' => 'Título editado', 'en' => 'Edited title']]);

    $this->get(route('home'))->assertSee('Título editado');

    SiteSection::query()->where('key', 'home.quote')->first()->update(['is_active' => false]);

    $this->get(route('home'))->assertDontSee('nuestro corazón está inquieto');
});

test('editable content works with a serializing cache store', function () {
    config(['cache.default' => 'file']);
    SiteSection::flushCache();
    UiText::flushCache();

    try {
        expect(site_section('home.hero')?->translate('title', 'es'))->toBe('Duc in altum');
        Once::flush();
        // Second read comes from the serialized cache, not from the database.
        expect(site_section('home.hero')?->translate('title', 'es'))->toBe('Duc in altum')
            ->and(UiText::resolve('nav.route', 'es'))->toBe('La ruta');
        Once::flush();
        expect(UiText::resolve('nav.route', 'en'))->toBe('The path');

        $this->get(route('home'))->assertOk()->assertSee('Duc in altum');
    } finally {
        SiteSection::flushCache();
        UiText::flushCache();
    }
});

test('the path page lists stages and topics', function () {
    $this->get(route('stages.index'))
        ->assertOk()
        ->assertSee('Mis temas de fe')
        ->assertSee('La Santísima Trinidad');
});

test('a stage page lists its topics', function () {
    $this->get(route('stages.show', 'lo-que-creemos'))
        ->assertOk()
        ->assertSee('Catecismo, parte 1')
        ->assertSee('La Encarnación');
});

test('a topic page shows its content and connections', function () {
    $this->get(route('topics.show', 'existe-dios-fe-y-razon'))
        ->assertOk()
        ->assertSee('¿Existe Dios? Fe y razón')
        ->assertSee('Fides et Ratio')
        ->assertSee('CIC 27');
});

test('a knowledge node page shows its neighbours and topics', function () {
    $this->get(route('nodes.show', 'cic-27'))
        ->assertOk()
        ->assertSee('El deseo de Dios')
        ->assertSee('Catecismo de la Iglesia Católica')
        ->assertSee('¿Existe Dios? Fe y razón');
});

test('pages render in english', function () {
    $this->withSession(['locale' => 'en'])
        ->get(route('stages.show', 'lo-que-creemos'))
        ->assertOk()
        ->assertSee('What we believe')
        ->assertSee('Catechism, part 1');
});

test('unpublished stages and topics are hidden', function () {
    $stage = Stage::factory()->unpublished()->create();
    $topic = Topic::factory()->unpublished()->create();

    $this->get(route('stages.show', $stage))->assertNotFound();
    $this->get(route('topics.show', $topic))->assertNotFound();
    $this->get(route('stages.index'))->assertDontSee($stage->translate('title'));
});

test('the graph page renders', function () {
    $this->get(route('graph.index'))->assertOk()->assertSee('El grafo de la fe');
});

test('the graph data connects stages, topics and knowledge nodes', function () {
    $data = $this->getJson(route('graph.data'))->assertOk()->json();

    $kinds = collect($data['nodes'])->pluck('kind')->unique()->sort()->values()->all();
    $ids = collect($data['nodes'])->pluck('id');

    expect($kinds)->toBe(['node', 'stage', 'topic'])
        ->and($data['links'])->not->toBeEmpty();

    foreach ($data['links'] as $link) {
        expect($ids)->toContain($link['source'])->toContain($link['target']);
    }
});

test('node connections include their translated relation in the graph', function () {
    $connection = NodeConnection::factory()->create();
    $connection->source->topics()->attach(Topic::query()->first());

    $links = collect($this->getJson(route('graph.data'))->json('links'));

    expect($links->firstWhere('source', 'n:'.$connection->source_id)['label'] ?? null)->toBe('explica');
});

test('the customer dashboard lists the stages', function () {
    $customer = userWithRole('customer');

    $this->actingAs($customer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Primeras preguntas')
        ->assertSee('Ir al sitio');
});

test('knowledge nodes are found through slug route binding', function () {
    $node = KnowledgeNode::factory()->create();

    $this->get(route('nodes.show', $node))->assertOk()->assertSee($node->translate('title'));
});
