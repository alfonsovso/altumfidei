<?php

use App\Http\Controllers\GraphController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\SaintController;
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

// Customer area (Livewire starter kit). Panel roles are sent to Filament.
Route::middleware(['auth', 'verified', 'customer.area'])->group(function () {
    Route::get('dashboard', [StageController::class, 'dashboard'])->name('dashboard');
});

require __DIR__.'/settings.php';
