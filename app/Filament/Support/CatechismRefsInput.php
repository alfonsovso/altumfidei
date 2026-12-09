<?php

namespace App\Filament\Support;

use App\Support\CatechismParagraphs;
use Filament\Forms\Components\TagsInput;

/**
 * Tags input for Catechism paragraph numbers ("27", "1700-1715").
 */
class CatechismRefsInput
{
    public static function make(): TagsInput
    {
        return TagsInput::make('catechism_refs')
            ->label(__('admin.fields.catechism_refs'))
            ->helperText(__('admin.reflections.catechism_help'))
            ->placeholder('27')
            ->nestedRecursiveRules(['regex:/^\d{1,4}(\s*[-–]\s*\d{1,4})?$/u'])
            // The model stores sorted, unique ints; tags are strings.
            ->formatStateUsing(fn (?array $state): array => array_map('strval', $state ?? []))
            ->dehydrateStateUsing(fn (?array $state): array => CatechismParagraphs::parse(implode(',', $state ?? [])));
    }
}
