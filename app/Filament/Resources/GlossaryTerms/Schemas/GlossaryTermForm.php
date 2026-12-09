<?php

namespace App\Filament\Resources\GlossaryTerms\Schemas;

use App\Filament\Support\CatechismRefsInput;
use App\Filament\Support\Translatable;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GlossaryTermForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        CatechismRefsInput::make(),
                    ]),
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("term.{$locale}")
                        ->label(__('admin.fields.term'))
                        ->required($primary)
                        ->maxLength(255),
                    Textarea::make("definition.{$locale}")
                        ->label(__('admin.fields.definition'))
                        ->rows(4),
                ]),
            ]);
    }
}
