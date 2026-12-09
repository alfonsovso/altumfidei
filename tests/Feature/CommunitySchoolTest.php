<?php

use App\Enums\CommentKind;
use App\Enums\DoubtStatus;
use App\Enums\NoteKind;
use App\Enums\ReflectionType;
use App\Filament\Pages\SiteSettingsPage;
use App\Filament\Resources\ChurchEntities\ChurchEntityResource;
use App\Filament\Resources\Courses\CourseResource;
use App\Filament\Resources\Lessons\LessonResource;
use App\Filament\Resources\Lessons\Pages\EditLesson;
use App\Filament\Resources\Milestones\MilestoneResource;
use App\Filament\Resources\PapalDocuments\PapalDocumentResource;
use App\Filament\Resources\Popes\PopeResource;
use App\Filament\Resources\PrayerIntentions\PrayerIntentionResource;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Milestone;
use App\Models\PapalDocument;
use App\Models\PersonalNote;
use App\Models\Pope;
use App\Models\PrayerIntention;
use App\Models\Question;
use App\Models\Rating;
use App\Models\Reflection;
use App\Models\Setting;
use App\Support\LiturgicalCalendar;
use App\Support\Locales;
use App\Support\Roles;
use App\Support\SiteSettings;
use Database\Seeders\FormationSeeder;
use Database\Seeders\SchoolSeeder;
use Database\Seeders\SiteContentSeeder;
use Database\Seeders\StudySeeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed([FormationSeeder::class, SiteContentSeeder::class, StudySeeder::class, SchoolSeeder::class]);
    $this->withSession(['locale' => 'es']);
});

afterEach(function () {
    Carbon::setTestNow();
});

test('the school, community and prayer pages render', function (string $route, string $text) {
    $this->get(route($route))->assertOk()->assertSee($text);
})->with([
    ['school.index', 'La Biblia, leída en la Iglesia'],
    ['school.churches', 'Iglesia maronita'],
    ['school.popes', 'León XIV'],
    ['community.index', 'Envía tu pregunta'],
    ['community.guidelines', 'Caridad ante todo'],
    ['prayer.index', 'Lectio divina'],
    ['prayer.lectio', 'Meditatio'],
    ['prayer.discernment', 'Consolación'],
    ['prayer.intentions', 'Intenciones'],
]);

test('the school offers the 24 churches sui iuris and no other confessions', function () {
    expect(DB::table('church_entities')->where('category', 'church')->count())->toBe(24);

    $this->get(route('school.churches'))
        ->assertSee('Iglesia greco-católica ucraniana')
        ->assertSee('Compañía de Jesús (jesuitas)')
        ->assertSee('Comunión y Liberación');
});

test('a lesson shows its quiz and readers can complete it', function () {
    $course = Course::query()->where('slug', 'la-biblia-en-la-iglesia')->firstOrFail();
    $first = $course->lessons()->firstOrFail();
    $second = $course->lessons()->skip(1)->firstOrFail();

    $this->get(route('school.course', $course))->assertOk()->assertSee($first->label());

    $this->get(route('school.lesson', [$course, $first]))
        ->assertOk()
        ->assertSee('¿Cuántos libros tiene la Biblia católica?')
        ->assertSee('data-correct="1"', escape: false);

    $user = userWithRole(Roles::CUSTOMER);

    $this->actingAs($user)
        ->post(route('school.lesson.complete', [$course, $first]))
        ->assertRedirect(route('school.lesson', [$course, $second]));

    expect(DB::table('lesson_completions')->where('user_id', $user->id)->where('lesson_id', $first->id)->exists())->toBeTrue();

    $this->get(route('school.index'))->assertSee('1 de 3 completadas');
});

test('lessons are scoped to their course and hidden when unpublished', function () {
    $bible = Course::query()->where('slug', 'la-biblia-en-la-iglesia')->firstOrFail();
    $other = Lesson::query()->where('slug', 'el-magisterio')->firstOrFail();

    $this->get(route('school.lesson', [$bible, $other]))->assertNotFound();

    $bible->update(['is_published' => false]);

    $this->get(route('school.course', $bible))->assertNotFound();
});

test('popes and their documents can be read', function () {
    $pope = Pope::query()->where('slug', 'juan-pablo-ii')->firstOrFail();
    $document = PapalDocument::query()->where('slug', 'fides-et-ratio')->firstOrFail();

    $this->get(route('school.pope', $pope))->assertOk()->assertSee('Fides et ratio');
    $this->get(route('school.document', [$pope, $document]))
        ->assertOk()
        ->assertSee('las dos alas')
        ->assertSee(route('catechism.show', 159), escape: false);

    $other = Pope::query()->where('slug', 'francisco')->firstOrFail();
    $this->get(route('school.document', [$other, $document]))->assertNotFound();
});

test('readers can propose corrections with a source and reply to comments', function () {
    $lesson = Lesson::query()->where('slug', 'que-es-la-biblia')->firstOrFail();
    $user = userWithRole(Roles::CUSTOMER);
    $url = route('community.comment', ['lesson', $lesson->id]);

    $this->actingAs($user)
        ->post($url, ['body' => 'El canon se fijó en Trento.', 'kind' => 'correction', 'source' => 'CIC 120'])
        ->assertRedirect($lesson->communityUrl().'#community');

    $correction = Comment::query()->sole();
    expect($correction->kind)->toBe(CommentKind::Correction)
        ->and($correction->source)->toBe('CIC 120')
        ->and($correction->is_approved)->toBeFalse();

    $correction->update(['is_approved' => true]);

    $this->post($url, ['body' => 'Gracias, lo reviso.', 'parent_id' => $correction->id]);

    $reply = Comment::query()->latest('id')->first();
    expect($reply->parent_id)->toBe($correction->id)
        ->and($reply->kind)->toBe(CommentKind::Comment);

    $reply->update(['is_approved' => true]);

    $this->get($lesson->communityUrl())
        ->assertSee('El canon se fijó en Trento.')
        ->assertSee('Fuente: CIC 120')
        ->assertSee('Gracias, lo reviso.');
});

test('the team comments without moderation and settings can close comments', function () {
    $reflection = Reflection::factory()->create();
    $url = route('community.comment', ['reflection', $reflection->id]);

    $this->actingAs(userWithRole(Roles::ADMIN))->post($url, ['body' => 'Comentario del autor.']);
    expect(Comment::query()->sole()->is_approved)->toBeTrue();

    Setting::putMany(['comments_enabled' => false]);
    $this->post($url, ['body' => 'Otro comentario.'])->assertNotFound();

    Setting::putMany(['comments_enabled' => true, 'corrections_enabled' => false]);
    $this->post($url, ['body' => 'Corrección', 'kind' => 'correction'])->assertSessionHasErrors('kind');
});

test('unknown community targets are rejected', function () {
    $this->actingAs(userWithRole(Roles::CUSTOMER))
        ->post(route('community.comment', ['user', 1]), ['body' => 'Hola mundo'])
        ->assertNotFound();
});

test('readers rate once and can change their rating', function () {
    $reflection = Reflection::factory()->create();
    $user = userWithRole(Roles::CUSTOMER);
    $url = route('community.rate', ['reflection', $reflection->id]);

    $this->actingAs($user)->post($url, ['stars' => 5]);
    $this->actingAs($user)->post($url, ['stars' => 3]);
    $this->actingAs(userWithRole(Roles::CUSTOMER))->post($url, ['stars' => 4]);

    expect(Rating::query()->count())->toBe(2)
        ->and($reflection->averageRating())->toBe(3.5);

    $this->actingAs($user)->post($url, ['stars' => 9])->assertSessionHasErrors('stars');
});

test('readers can send questions that wait to be answered', function () {
    $user = userWithRole(Roles::CUSTOMER);

    $this->actingAs($user)
        ->post(route('questions.store'), ['question' => '¿Por qué los católicos se confiesan con un sacerdote?', 'details' => 'Vengo de una iglesia evangélica.'])
        ->assertRedirect(route('community.index').'#ask');

    $question = Question::query()->where('user_id', $user->id)->sole();
    expect($question->is_published)->toBeFalse()
        ->and($question->isAnswered())->toBeFalse()
        ->and($question->translate('question'))->toContain('Vengo de una iglesia evangélica.');

    $this->get(route('questions.show', $question))->assertNotFound();

    Setting::putMany(['reader_questions_enabled' => false]);
    $this->actingAs($user)->post(route('questions.store'), ['question' => 'Otra pregunta de prueba'])->assertNotFound();
});

test('a question page shows the answer and its conversation', function () {
    $question = Question::query()->published()->firstOrFail();

    $this->get(route('questions.show', $question))
        ->assertOk()
        ->assertSee($question->label())
        ->assertSee('Enseñanza de la Iglesia');
});

test('doubts show whether they are open or answered', function () {
    $answer = Reflection::factory()->create(['title' => ['es' => 'Lo que descubrí sobre la confesión']]);
    $doubt = Reflection::factory()->create([
        'type' => ReflectionType::Doubt,
        'title' => ['es' => '¿Por qué confesarme con un sacerdote?'],
        'resolution_id' => $answer->id,
    ]);
    $open = Reflection::factory()->create(['type' => ReflectionType::Doubt, 'title' => ['es' => '¿Dios me escucha?']]);

    expect($open->fresh()->doubt_status)->toBe(DoubtStatus::Open)
        ->and($answer->fresh()->doubt_status)->toBeNull();

    $this->get(route('journal.show', $doubt))->assertSee('Lo que descubrí sobre la confesión');
    $this->get(route('journal.show', $answer))->assertSee('¿Por qué confesarme con un sacerdote?');

    $this->get(route('journal.index', ['tipo' => 'doubt', 'estado' => 'open']))
        ->assertSee('¿Dios me escucha?')
        ->assertDontSee('Lo que descubrí sobre la confesión');
});

test('my path shows only the published milestones', function () {
    Milestone::query()->create(['title' => ['es' => 'El día que volví a misa'], 'period' => '2019', 'is_published' => true]);

    $this->get(route('about'))
        ->assertSee('El día que volví a misa')
        ->assertDontSee('Lo que aprendí y lo que me dejó preguntas');
});

test('intentions are moderated and each visitor prays once', function () {
    $user = userWithRole(Roles::CUSTOMER);

    $this->actingAs($user)
        ->post(route('prayer.intentions.store'), ['body' => 'Por mi madre enferma.', 'is_anonymous' => '1'])
        ->assertRedirect(route('prayer.intentions'));

    $intention = PrayerIntention::query()->sole();
    expect($intention->is_approved)->toBeFalse()
        ->and($intention->authorName())->toBeNull();

    $this->post(route('prayer.intentions.pray', $intention))->assertNotFound();

    $intention->update(['is_approved' => true]);

    $this->post(route('prayer.intentions.pray', $intention));
    $this->post(route('prayer.intentions.pray', $intention));

    expect($intention->fresh()->prayers_count)->toBe(1);

    $this->get(route('prayer.intentions'))->assertSee('Por mi madre enferma.')->assertSee('Alguien');
});

test('the notebook is private to its owner', function () {
    $this->get(route('notes.index'))->assertRedirect(route('login'));

    $owner = userWithRole(Roles::CUSTOMER);

    $this->actingAs($owner)
        ->post(route('notes.store'), ['kind' => 'lectio', 'title' => 'Lectio', 'data' => ['passage' => 'Mc 4,35-41', 'oratio' => 'Señor, calma mi tormenta.', 'situation' => 'ignorado']]);

    $note = PersonalNote::query()->sole();
    expect($note->kind)->toBe(NoteKind::Lectio)
        ->and($note->data)->toBe(['passage' => 'Mc 4,35-41', 'oratio' => 'Señor, calma mi tormenta.']);

    $this->get(route('notes.edit', $note))->assertOk()->assertSee('Señor, calma mi tormenta.');

    $this->actingAs(userWithRole(Roles::CUSTOMER))->get(route('notes.edit', $note))->assertNotFound();
    $this->delete(route('notes.destroy', $note))->assertNotFound();

    $this->actingAs($owner)->post(route('notes.store'), ['kind' => 'free'])->assertSessionHasErrors('body');
});

test('english can be switched off from the site settings', function () {
    expect(Locales::supported())->toBe(['es', 'en']);

    Setting::putMany(['english_enabled' => false]);

    expect(Locales::supported())->toBe(['es'])
        ->and(Locales::hasChoice())->toBeFalse();

    $this->get(route('locale.switch', 'en'))->assertNotFound();
    $this->withSession(['locale' => 'en'])->get(route('school.index'))->assertSee('Escuela')->assertDontSee('Learning step by step');
});

test('only admins can open the site settings page and save it', function () {
    $this->actingAs(userWithRole(Roles::USER))->get(SiteSettingsPage::getUrl())->assertForbidden();

    $this->actingAs(userWithRole(Roles::ADMIN));
    $this->get(SiteSettingsPage::getUrl())->assertOk()->assertSee('Inglés activado');

    Livewire::test(SiteSettingsPage::class)
        ->set('data.english_enabled', false)
        ->set('data.ratings_enabled', false)
        ->call('save')
        ->assertHasNoErrors();

    expect(SiteSettings::englishEnabled())->toBeFalse()
        ->and(SiteSettings::ratingsEnabled())->toBeFalse()
        ->and(SiteSettings::commentsEnabled())->toBeTrue();
});

test('the calendar can be browsed by month and day', function () {
    Carbon::setTestNow('2026-12-07 10:00:00');

    $this->get(route('calendar.index'))
        ->assertOk()
        ->assertSee('Lunes de la II semana de Adviento')
        ->assertSee('Año litúrgico 2026–2027');

    $this->get(route('calendar.index', ['mes' => '2027-03', 'dia' => '2027-03-19']))
        ->assertOk()
        ->assertSee('San José')
        ->assertSee('Solemnidad');

    $this->get(route('calendar.index', ['mes' => '2027-13', 'dia' => 'nada']))->assertOk();
});

test('liturgical days are named as in the liturgy', function () {
    app()->setLocale('es');

    expect(LiturgicalCalendar::day(Carbon::parse('2026-12-13'))->label())->toBe('III Domingo de Adviento')
        ->and(LiturgicalCalendar::day(Carbon::parse('2026-12-07'))->label())->toBe('Lunes de la II semana de Adviento')
        ->and(LiturgicalCalendar::day(Carbon::parse('2027-03-22'))->label())->toBe('Lunes Santo')
        ->and(LiturgicalCalendar::day(Carbon::parse('2027-12-25'))->label())->toBe('Natividad del Señor');

    app()->setLocale('en');

    expect(LiturgicalCalendar::day(Carbon::parse('2027-11-14'))->label())->toBe('33rd Sunday in Ordinary Time');
});

test('the new panel resources render for the team', function (string $resource) {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));

    $this->get($resource::getUrl('index'))->assertOk();
    $this->get($resource::getUrl('create'))->assertOk();
})->with([
    MilestoneResource::class,
    CourseResource::class,
    LessonResource::class,
    ChurchEntityResource::class,
    PopeResource::class,
    PapalDocumentResource::class,
    PrayerIntentionResource::class,
]);

test('a lesson with its quiz can be edited from the panel', function () {
    $this->actingAs(userWithRole(Roles::SUPER_ADMIN));
    $lesson = Lesson::query()->where('slug', 'que-es-la-biblia')->firstOrFail();

    $this->get(LessonResource::getUrl('edit', ['record' => $lesson]))->assertOk();

    Livewire::test(EditLesson::class, ['record' => $lesson->getRouteKey()])
        ->call('save')
        ->assertHasNoFormErrors();

    $quiz = $lesson->fresh()->quizFor('es');

    expect($quiz)->toHaveCount(2)
        ->and($quiz[0]['question'])->toBe('¿Cuántos libros tiene la Biblia católica?')
        ->and(collect($quiz[0]['options'])->firstWhere('correct', true)['text'])->toBe('73');
});
