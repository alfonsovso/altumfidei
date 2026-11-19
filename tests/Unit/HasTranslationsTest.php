<?php

use App\Models\Stage;
use Tests\TestCase;

uses(TestCase::class);

test('translate returns the value for the current locale', function () {
    $stage = new Stage(['title' => ['es' => 'Hola', 'en' => 'Hello']]);

    app()->setLocale('es');
    expect($stage->translate('title'))->toBe('Hola');

    app()->setLocale('en');
    expect($stage->translate('title'))->toBe('Hello');
});

test('translate falls back to another locale when missing', function () {
    $stage = new Stage(['title' => ['es' => 'Solo español', 'en' => '']]);

    expect($stage->translate('title', 'en'))->toBe('Solo español');
});

test('translate returns null for empty values', function () {
    $stage = new Stage(['subtitle' => null]);

    expect($stage->translate('subtitle'))->toBeNull();
});

test('setTranslation updates a single locale', function () {
    $stage = new Stage(['title' => ['es' => 'Uno', 'en' => 'One']]);
    $stage->setTranslation('title', 'en', 'First');

    expect($stage->title)->toBe(['es' => 'Uno', 'en' => 'First']);
});
