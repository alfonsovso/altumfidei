<?php

use App\Enums\NodeType;
use App\Filament\Resources\KnowledgeNodes\KnowledgeNodeResource;
use App\Filament\Resources\KnowledgeNodes\Pages\CreateKnowledgeNode;
use App\Filament\Resources\KnowledgeNodes\Pages\EditKnowledgeNode;
use App\Filament\Resources\KnowledgeNodes\RelationManagers\OutgoingConnectionsRelationManager;
use App\Filament\Resources\SiteSections\Pages\EditSiteSection;
use App\Filament\Resources\SiteSections\SiteSectionResource;
use App\Filament\Resources\Stages\Pages\CreateStage;
use App\Filament\Resources\Stages\Pages\EditStage;
use App\Filament\Resources\Stages\Pages\ListStages;
use App\Filament\Resources\Stages\StageResource;
use App\Filament\Resources\Topics\Pages\CreateTopic;
use App\Filament\Resources\Topics\TopicResource;
use App\Filament\Resources\UiTexts\Pages\EditUiText;
use App\Filament\Resources\UiTexts\UiTextResource;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\UserResource;
use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use App\Models\SiteSection;
use App\Models\Stage;
use App\Models\Topic;
use App\Models\UiText;
use App\Models\User;
use App\Support\Roles;
use BezhanSalleh\FilamentShield\Resources\Roles\RoleResource;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

beforeEach(function () {
    $this->superAdmin = userWithRole(Roles::SUPER_ADMIN);
});

test('super-admin can open every resource', function (string $resource) {
    $this->actingAs($this->superAdmin)
        ->get($resource::getUrl('index'))
        ->assertOk();

    $this->get($resource::getUrl('create'))->assertOk();
})->with([
    StageResource::class,
    TopicResource::class,
    KnowledgeNodeResource::class,
    SiteSectionResource::class,
    UiTextResource::class,
    UserResource::class,
    RoleResource::class,
]);

test('the dashboard renders in both languages', function (string $locale) {
    $this->actingAs($this->superAdmin)
        ->withSession(['locale' => $locale])
        ->get('/admin')
        ->assertOk()
        ->assertSee($locale === 'es' ? 'Contenido formativo' : 'Formation content')
        ->assertSee($locale === 'es' ? 'Diario y estudio' : 'Journal &amp; study', escape: false);
})->with(['es', 'en']);

test('the panel navigation links back to the public website', function (string $locale, string $label) {
    $this->actingAs($this->superAdmin)
        ->withSession(['locale' => $locale])
        ->get('/admin')
        ->assertOk()
        ->assertSeeInOrder([$locale === 'es' ? 'Escritorio' : 'Dashboard', $label])
        ->assertSee(route('home'), escape: false);
})->with([['es', 'Ir al sitio'], ['en', 'Go to website']]);

test('admin cannot manage roles', function () {
    $this->actingAs(userWithRole(Roles::ADMIN))
        ->get(RoleResource::getUrl('index'))
        ->assertForbidden();
});

test('user role can edit content but not manage users', function () {
    $this->actingAs(userWithRole(Roles::USER));

    $this->get(StageResource::getUrl('index'))->assertOk();
    $this->get(UserResource::getUrl('index'))->assertForbidden();
});

test('a stage can be created with spanish and english texts', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateStage::class)
        ->fillForm([
            'title' => ['es' => 'Nueva etapa', 'en' => 'New stage'],
            'subtitle' => ['es' => 'Subtítulo', 'en' => 'Subtitle'],
            'slug' => 'nueva-etapa',
            'position' => 8,
            'is_published' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $stage = Stage::query()->where('slug', 'nueva-etapa')->firstOrFail();

    expect($stage->title)->toBe(['es' => 'Nueva etapa', 'en' => 'New stage'])
        ->and($stage->translate('subtitle', 'en'))->toBe('Subtitle');
});

test('the spanish title and a valid slug are required', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateStage::class)
        ->fillForm([
            'title' => ['es' => '', 'en' => 'Only english'],
            'slug' => 'not a slug!',
        ])
        ->call('create')
        ->assertHasFormErrors(['title.es' => 'required', 'slug']);
});

test('a stage can be edited and lists its topics', function () {
    $this->actingAs($this->superAdmin);
    $stage = Stage::factory()->create();
    Topic::factory()->for($stage)->create(['title' => ['es' => 'Tema hijo', 'en' => 'Child topic']]);

    Livewire::test(EditStage::class, ['record' => $stage->getRouteKey()])
        ->fillForm(['title' => ['es' => 'Editada', 'en' => 'Edited']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($stage->refresh()->translate('title', 'es'))->toBe('Editada');

    Livewire::test(ListStages::class)->assertCanSeeTableRecords([$stage]);
});

test('a topic can be created and linked to knowledge nodes', function () {
    $this->actingAs($this->superAdmin);
    $stage = Stage::factory()->create();
    $node = KnowledgeNode::factory()->create();

    Livewire::test(CreateTopic::class)
        ->fillForm([
            'stage_id' => $stage->id,
            'slug' => 'nuevo-tema',
            'title' => ['es' => 'Nuevo tema', 'en' => 'New topic'],
            'content' => ['es' => '<p>Contenido</p>', 'en' => '<p>Content</p>'],
            'nodes' => [$node->id],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $topic = Topic::query()->where('slug', 'nuevo-tema')->firstOrFail();

    expect($topic->stage_id)->toBe($stage->id)
        ->and($topic->nodes->pluck('id')->all())->toBe([$node->id]);
});

test('a knowledge node can be created', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateKnowledgeNode::class)
        ->fillForm([
            'type' => NodeType::Verse->value,
            'slug' => 'jn-1-1',
            'reference' => 'Jn 1,1',
            'title' => ['es' => 'En el principio era el Verbo', 'en' => 'In the beginning was the Word'],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(KnowledgeNode::query()->where('slug', 'jn-1-1')->firstOrFail()->type)->toBe(NodeType::Verse);
});

test('knowledge nodes can be connected from the relation manager', function () {
    $this->actingAs($this->superAdmin);
    [$source, $target] = KnowledgeNode::factory()->count(2)->create();

    Livewire::test(OutgoingConnectionsRelationManager::class, [
        'ownerRecord' => $source,
        'pageClass' => EditKnowledgeNode::class,
    ])
        ->callAction(TestAction::make('create')->table(), [
            'target_id' => $target->id,
            'relation' => ['es' => 'cita', 'en' => 'quotes'],
        ])
        ->assertHasNoActionErrors();

    $connection = NodeConnection::query()->firstOrFail();

    expect($connection->source_id)->toBe($source->id)
        ->and($connection->target_id)->toBe($target->id)
        ->and($connection->translate('relation', 'en'))->toBe('quotes');
});

test('site sections are editable in both languages', function () {
    $this->actingAs($this->superAdmin);
    $section = SiteSection::factory()->create(['key' => 'home.hero']);

    Livewire::test(EditSiteSection::class, ['record' => $section->getRouteKey()])
        ->fillForm(['title' => ['es' => 'Bienvenidos', 'en' => 'Welcome']])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(site_section('home.hero')->translate('title', 'en'))->toBe('Welcome');
});

test('interface texts are editable in both languages', function () {
    $this->actingAs($this->superAdmin);
    $text = UiText::query()->create(['key' => 'nav.route', 'group' => 'nav', 'value' => ['es' => 'La ruta', 'en' => 'The path']]);

    Livewire::test(EditUiText::class, ['record' => $text->getRouteKey()])
        ->fillForm(['value' => ['es' => 'El itinerario', 'en' => 'The journey']])
        ->call('save')
        ->assertHasNoFormErrors();

    app()->setLocale('en');
    expect(ui('nav.route'))->toBe('The journey');
});

test('users created from the panel need a strong password', function () {
    $this->actingAs($this->superAdmin);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'Weak', 'email' => 'weak@email.com', 'password' => 'password'])
        ->call('create')
        ->assertHasFormErrors(['password']);

    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'Strong', 'email' => 'strong@email.com', 'password' => 'Password1234+'])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(User::query()->where('email', 'strong@email.com')->exists())->toBeTrue();
});
