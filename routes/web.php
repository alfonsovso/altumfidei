<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CatechismController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\PersonalNoteController;
use App\Http\Controllers\PrayerController;
use App\Http\Controllers\SaintController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('locale/{locale}', LocaleController::class)->name('locale.switch');

Route::get('ruta', [StageController::class, 'index'])->name('stages.index');
Route::get('ruta/{stage}', [StageController::class, 'show'])->name('stages.show');
Route::get('temas/{topic}', TopicController::class)->name('topics.show');
Route::get('nodos/{node}', NodeController::class)->name('nodes.show');
Route::get('santos', [SaintController::class, 'index'])->name('saints.index');
Route::get('santos/{saint}', [SaintController::class, 'show'])->name('saints.show');
Route::get('grafo', [GraphController::class, 'index'])->name('graph.index');
Route::get('grafo/datos', [GraphController::class, 'data'])->name('graph.data');

// Faith journal and testimony.
Route::get('mi-camino', AboutController::class)->name('about');
Route::get('diario', [JournalController::class, 'index'])->name('journal.index');
Route::get('diario/{reflection}', [JournalController::class, 'show'])->name('journal.show');

// Community: comments, replies, corrections, ratings and readers' questions.
Route::get('comunidad', [CommunityController::class, 'index'])->name('community.index');
Route::get('comunidad/normas', [CommunityController::class, 'guidelines'])->name('community.guidelines');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::post('comunidad/{type}/{id}/comentarios', [CommunityController::class, 'comment'])
        ->whereAlpha('type')->whereNumber('id')->middleware('throttle:6,1')->name('community.comment');
    Route::post('comunidad/{type}/{id}/valoracion', [CommunityController::class, 'rate'])
        ->whereAlpha('type')->whereNumber('id')->middleware('throttle:20,1')->name('community.rate');
    Route::post('preguntas', [CommunityController::class, 'ask'])->middleware('throttle:3,1')->name('questions.store');
});

// School: courses and lessons, the Catholic family of Churches, the popes.
Route::get('escuela', [SchoolController::class, 'index'])->name('school.index');
Route::get('escuela/iglesias', [SchoolController::class, 'churches'])->name('school.churches');
Route::get('escuela/papas', [SchoolController::class, 'popes'])->name('school.popes');
Route::get('escuela/papas/{pope}', [SchoolController::class, 'pope'])->name('school.pope');
Route::get('escuela/papas/{pope}/{document:slug}', [SchoolController::class, 'document'])->scopeBindings()->name('school.document');
Route::get('escuela/cursos/{course}', [SchoolController::class, 'course'])->name('school.course');
Route::get('escuela/cursos/{course}/{lesson}', [SchoolController::class, 'lesson'])->scopeBindings()->name('school.lesson');
Route::post('escuela/cursos/{course}/{lesson}/completar', [SchoolController::class, 'complete'])
    ->scopeBindings()->middleware(['auth', 'verified'])->name('school.lesson.complete');

// Prayer: lectio divina, discernment and the intentions wall.
Route::get('oracion', [PrayerController::class, 'index'])->name('prayer.index');
Route::get('oracion/lectio-divina', [PrayerController::class, 'lectio'])->name('prayer.lectio');
Route::get('oracion/discernimiento', [PrayerController::class, 'discernment'])->name('prayer.discernment');
Route::get('oracion/rosario', [PrayerController::class, 'rosary'])->name('prayer.rosary');
Route::get('oracion/senal-de-la-cruz', [PrayerController::class, 'cross'])->name('prayer.cross');
Route::get('oracion/santa-misa', [PrayerController::class, 'mass'])->name('prayer.mass');
Route::get('oracion/intenciones', [PrayerController::class, 'intentions'])->name('prayer.intentions');
Route::post('oracion/intenciones', [PrayerController::class, 'storeIntention'])
    ->middleware(['auth', 'verified', 'throttle:3,1'])->name('prayer.intentions.store');
Route::post('oracion/intenciones/{intention}/rece', [PrayerController::class, 'prayFor'])
    ->middleware('throttle:30,1')->name('prayer.intentions.pray');

// A reader's private notebook.
Route::middleware(['auth', 'verified'])->prefix('mi-diario')->name('notes.')->group(function () {
    Route::get('/', [PersonalNoteController::class, 'index'])->name('index');
    Route::post('/', [PersonalNoteController::class, 'store'])->middleware('throttle:20,1')->name('store');
    Route::get('{note}', [PersonalNoteController::class, 'edit'])->name('edit');
    Route::put('{note}', [PersonalNoteController::class, 'update'])->name('update');
    Route::delete('{note}', [PersonalNoteController::class, 'destroy'])->name('destroy');
});

// Study library.
Route::get('biblioteca', [LibraryController::class, 'index'])->name('library.index');
Route::get('preguntas', [LibraryController::class, 'questions'])->name('questions.index');
Route::get('preguntas/{question}', [LibraryController::class, 'question'])->name('questions.show');
Route::get('glosario', [LibraryController::class, 'glossary'])->name('glossary.index');
Route::get('oraciones', [LibraryController::class, 'prayers'])->name('prayers.index');
Route::get('oraciones/{prayer}', [LibraryController::class, 'prayer'])->name('prayers.show');
Route::get('recursos', [LibraryController::class, 'resources'])->name('resources.index');
Route::get('examen-de-conciencia', [LibraryController::class, 'examination'])->name('examination.index');
Route::get('calendario', CalendarController::class)->name('calendar.index');
Route::get('catecismo', [CatechismController::class, 'index'])->name('catechism.index');
Route::get('catecismo/ir', [CatechismController::class, 'go'])->name('catechism.go');
Route::get('catecismo/{number}', [CatechismController::class, 'show'])->whereNumber('number')->name('catechism.show');
Route::get('buscar', SearchController::class)->name('search');

// Customer area (Livewire starter kit). Panel roles are sent to Filament.
Route::middleware(['auth', 'verified', 'customer.area'])->group(function () {
    Route::get('dashboard', [StageController::class, 'dashboard'])->name('dashboard');
});

require __DIR__.'/settings.php';
