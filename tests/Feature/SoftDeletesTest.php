<?php

use App\Filament\Resources\KnowledgeNodes\Pages\EditKnowledgeNode;
use App\Filament\Resources\KnowledgeNodes\RelationManagers\OutgoingConnectionsRelationManager;
use App\Filament\Resources\Stages\Pages\EditStage;
use App\Filament\Resources\Stages\Pages\ListStages;
use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use App\Models\Saint;
use App\Models\SiteSection;
use App\Models\Stage;
use App\Models\Topic;
use App\Models\UiText;
use App\Models\User;
use App\Support\Roles;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\RestoreAction;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

test('every model goes to the trash instead of being erased', function (string $model) {
    $record = $model::factory()->create();

    $record->delete();

    $this->assertSoftDeleted($record);
    expect($model::withTrashed()->find($record->getKey())->trashed())->toBeTrue();

    $record->restore();
    expect($model::query()->find($record->getKey()))->not->toBeNull();
})->with([
    Stage::class, Topic::class, KnowledgeNode::class, NodeConnection::class,
    Saint::class, SiteSection::class, UiText::class, User::class,
]);

test('trashed content disappears from the public site', function () {
    $this->withSession(['locale' => 'es']);
    $topic = Topic::factory()->create();
    $saint = Saint::factory()->create();

    $topic->delete();
    $saint->delete();

    $this->get(route('topics.show', $topic->slug))->assertNotFound();
    $this->get(route('saints.show', $saint->slug))->assertNotFound();
});

test('topics of a trashed stage are hidden too', function () {
    $topic = Topic::factory()->create();

    $topic->stage->delete();

    $this->get(route('topics.show', $topic->slug))->assertNotFound();
    expect(Topic::query()->published()->whereKey($topic->id)->exists())->toBeFalse();
});

test('trashed interface texts fall back to the language file', function () {
    $text = UiText::query()->create(['key' => 'nav.route', 'group' => 'nav', 'value' => ['es' => 'Otro', 'en' => 'Other']]);
    app()->setLocale('es');
    expect(ui('nav.route'))->toBe('Otro');

    $text->delete();
    expect(ui('nav.route'))->toBe('La ruta');

    $text->restore();
    expect(ui('nav.route'))->toBe('Otro');
});

test('a trashed node does not break the pages of its neighbours', function () {
    $connection = NodeConnection::factory()->create();

    $connection->target->delete();

    $this->get(route('nodes.show', $connection->source))->assertOk();
    expect($connection->source->neighbours())->toHaveCount(0);
});

test('a trashed connection can be created again', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
    $connection = NodeConnection::factory()->create();
    $connection->delete();

    Livewire::test(OutgoingConnectionsRelationManager::class, [
        'ownerRecord' => $connection->source,
        'pageClass' => EditKnowledgeNode::class,
    ])
        ->callAction(TestAction::make('create')->table(), ['target_id' => $connection->target_id])
        ->assertHasNoActionErrors();

    expect(NodeConnection::query()->count())->toBe(1)
        ->and(NodeConnection::onlyTrashed()->count())->toBe(1);
});

test('trashed records can be listed and restored from filament', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
    $stage = Stage::factory()->create();
    $stage->delete();

    Livewire::test(ListStages::class)
        ->assertCanNotSeeTableRecords([$stage])
        ->filterTable('trashed', false) // only trashed
        ->assertCanSeeTableRecords([$stage]);

    Livewire::test(EditStage::class, ['record' => $stage->getRouteKey()])
        ->callAction(RestoreAction::class);

    expect($stage->refresh()->trashed())->toBeFalse();
});

test('re-seeding respects what was moved to the trash', function () {
    $this->seed(DatabaseSeeder::class);

    Topic::query()->where('slug', 'la-encarnacion')->first()->delete();
    SiteSection::query()->where('key', 'home.quote')->first()->delete();

    $this->seed(DatabaseSeeder::class);

    expect(Topic::query()->where('slug', 'la-encarnacion')->exists())->toBeFalse()
        ->and(Topic::onlyTrashed()->where('slug', 'la-encarnacion')->exists())->toBeTrue()
        ->and(SiteSection::query()->where('key', 'home.quote')->exists())->toBeFalse();
});

test('the four role accounts are restored by the seeder', function () {
    $this->seed(DatabaseSeeder::class);
    User::query()->where('email', 'admin@email.com')->first()->delete();

    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('email', 'admin@email.com')->exists())->toBeTrue();
});

test('user role cannot empty the trash', function () {
    $user = userWithRole(Roles::USER);

    expect($user->can('ForceDelete:Stage'))->toBeFalse()
        ->and($user->can('Restore:Stage'))->toBeFalse()
        ->and(userWithRole(Roles::ADMIN)->can('ForceDelete:Stage'))->toBeTrue();
});
