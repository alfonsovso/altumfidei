<?php

namespace App\Filament\Resources\Stages\Schemas;

use App\Filament\Support\Translatable;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Translatable::tabs(fn (string $locale, bool $primary): array => [
                    TextInput::make("title.{$locale}")
                        ->label(__('admin.fields.title'))
                        ->required($primary)
                        ->maxLength(255),
                    TextInput::make("subtitle.{$locale}")
                        ->label(__('admin.fields.subtitle'))
                        ->maxLength(255),
                    TextInput::make("catechism_part.{$locale}")
                        ->label(__('admin.fields.catechism_part'))
                        ->maxLength(255),
                    Textarea::make("description.{$locale}")
                        ->label(__('admin.fields.description'))
                        ->rows(4),
                ]),
                Section::make(__('admin.sections.settings'))
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextInput::make('slug')
                            ->label(__('admin.fields.slug'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label(__('admin.fields.position'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label(__('admin.fields.is_published'))
                            ->default(true),
                    ]),
            ]);
    }
}
